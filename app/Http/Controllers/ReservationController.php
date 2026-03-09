<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\EventDay;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Services\AuditLogService;

class ReservationController extends Controller
{

    /**
     * 予約登録
     */
    public function store(
        StoreReservationRequest $request,
        string $org,
        string $event,
        string $date,
        AuditLogService $auditLogService
    ) {

        $orgModel   = $request->attributes->get('organization');
        $eventModel = $request->attributes->get('event');

        $user = $request->user();
        abort_if(!$user, 401, '予約にはログインが必要です。');

        $validated = $request->validated();

        $day = EventDay::where('event_id', $eventModel->id)
            ->where('date', $date)
            ->first();

        if (!$day) {
            return back()
                ->withErrors(['date' => 'この日は受付日として登録されていません。'])
                ->withInput();
        }

        if (!$day->is_open) {
            return back()
                ->withErrors(['pickup_time' => 'この日は受付停止です。'])
                ->withInput();
        }

        try {

            DB::transaction(function () use ($day, $user, $validated, $request, $auditLogService) {

                $already = Reservation::where('event_day_id', $day->id)
                    ->where('user_id', $user->id)
                    ->exists();

                if ($already) {
                    throw ValidationException::withMessages([
                        'pickup_time' => '本日はすでに予約済みです（1日1予約）。',
                    ]);
                }

                if ($day->capacity !== null) {

                    $dayTotal = Reservation::where('event_day_id', $day->id)->sum('quantity');

                    $newTotal = $dayTotal + (int)$validated['quantity'];

                    if ($newTotal > $day->capacity) {
                        throw ValidationException::withMessages([
                            'quantity' => '本日の上限を超えます。',
                        ]);
                    }
                }

                $reservation = Reservation::create([
                    'event_day_id' => $day->id,
                    'user_id'      => $user->id,
                    'name'         => $user->name ?? '（名称未設定）',
                    'quantity'     => (int)$validated['quantity'],
                    'pickup_time'  => $validated['pickup_time'] . ':00',
                    'note'         => $validated['note'] ?? null,
                    'picked_up_at' => null,
                ]);

                $auditLogService->logReservationAction(
                    'created',
                    $reservation,
                    null,
                    $reservation->toArray(),
                    $request
                );

            });

        } catch (ValidationException $e) {

            return back()->withErrors($e->errors())->withInput();

        }

        $dateFormatted = \Carbon\Carbon::parse($day->date)->format('Y-m-d');

        return redirect()->route('event.home', [
            'org'   => $orgModel->slug,
            'event' => $eventModel->slug,
        ])->with('status', '予約しました。');
    }



    /**
     * 予約更新
     */
    public function update(
        StoreReservationRequest $request,
        string $org,
        string $event,
        string $date,
        Reservation $reservation,
        AuditLogService $auditLogService
    )
    {

        $orgModel   = $request->attributes->get('organization');
        $eventModel = $request->attributes->get('event');

        $user = $request->user();
        abort_if(!$user, 401);

        $validated = $request->validated();

        $day = EventDay::where('event_id', $eventModel->id)
            ->where('date', $date)
            ->firstOrFail();

        if ($reservation->event_day_id !== $day->id) {
            abort(404);
        }

        if ($reservation->user_id !== $user->id) {
            abort(403);
        }

        if (!$day->is_open) {
            return back()
                ->withErrors(['pickup_time' => 'この日は受付停止のため変更できません。'])
                ->withInput();
        }

        try {

            DB::transaction(function () use ($day, $reservation, $validated, $request, $auditLogService) {

                if ($day->capacity !== null) {

                    $dayTotalExcludingMine = Reservation::where('event_day_id', $day->id)
                        ->where('id', '!=', $reservation->id)
                        ->sum('quantity');

                    $newTotal = $dayTotalExcludingMine + (int)$validated['quantity'];

                    if ($newTotal > $day->capacity) {
                        throw ValidationException::withMessages([
                            'quantity' => '本日の上限を超えます。',
                        ]);
                    }
                }

                $before = $reservation->toArray();

                $reservation->update([
                    'quantity'    => (int)$validated['quantity'],
                    'pickup_time' => $validated['pickup_time'] . ':00',
                    'note'        => $validated['note'] ?? null,
                ]);

                $auditLogService->logReservationAction(
                    'updated',
                    $reservation,
                    $before,
                    $reservation->fresh()->toArray(),
                    $request
                );

            });

        } catch (ValidationException $e) {

            return back()->withErrors($e->errors())->withInput();

        }

        $dateFormatted = \Carbon\Carbon::parse($day->date)->format('Y-m-d');

        return redirect()->route('event.home', [
            'org'   => $orgModel->slug,
            'event' => $eventModel->slug,
        ])->with('status', '予約を変更しました。');
    }



    /**
     * 予約取消
     */
    public function destroy(
        Request $request,
        string $org,
        string $event,
        string $date,
        Reservation $reservation,
        AuditLogService $auditLogService
    )
    {

        $orgModel   = $request->attributes->get('organization');
        $eventModel = $request->attributes->get('event');

        $user = $request->user();
        abort_if(!$user, 401);

        $day = EventDay::where('event_id', $eventModel->id)
            ->where('date', $date)
            ->firstOrFail();

        if ($reservation->event_day_id !== $day->id) {
            abort(404);
        }

        if ($reservation->user_id !== $user->id) {
            abort(403);
        }

        if (!$day->is_open) {
            return back()->withErrors([
                'cancel' => 'この日は受付停止のため取消できません。',
            ]);
        }

        $before = $reservation->toArray();

        $reservation->delete();

        $auditLogService->logReservationAction(
            'deleted',
            null,
            $before,
            null,
            $request
        );

        $dateFormatted = \Carbon\Carbon::parse($day->date)->format('Y-m-d');

        return redirect()->route('event.home', [
            'org'   => $orgModel->slug,
            'event' => $eventModel->slug,
        ])->with('status', '予約を取消しました。');
    }



    /**
     * 受取トグル
     */
    public function togglePickup(
        Request $request,
        string $org,
        string $event,
        string $date,
        Reservation $reservation,
        AuditLogService $auditLogService
    )
    {

        $eventModel = $request->attributes->get('event');

        $day = EventDay::where('event_id', $eventModel->id)
            ->where('date', $date)
            ->firstOrFail();

        if ($reservation->event_day_id !== $day->id) {
            abort(404);
        }

        abort_if(!$request->user(), 401);

        $before = $reservation->toArray();

        if ($reservation->picked_up_at) {
            $reservation->picked_up_at = null;
        } else {
            $reservation->picked_up_at = now();
        }

        $reservation->save();

        $auditLogService->logReservationAction(
            'pickup_toggled',
            $reservation,
            $before,
            $reservation->fresh()->toArray(),
            $request
        );

        return redirect()->route('eventday.admin', [
            'org' => $org,
            'event' => $event,
            'date' => $date,
        ])->with('status', '受取状態を更新しました。');
    }

}