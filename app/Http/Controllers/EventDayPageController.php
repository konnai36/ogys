<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EventDay;
use App\Models\Reservation;
use Carbon\Carbon;

class EventDayPageController extends Controller
{
    public function show(Request $request, string $org, string $event, string $date)
    {
        $orgModel   = $request->attributes->get('organization');
        $eventModel = $request->attributes->get('event');

        $day = EventDay::where('event_id', $eventModel->id)
            ->where('date', $date)
            ->firstOrFail();

        // この日の予約一覧を取得（内部計算用）
        $reservations = Reservation::where('event_day_id', $day->id)
            ->orderBy('pickup_time')
            ->orderBy('id')
            ->get();

        // 配布予定個数
        $totalQty = (int) $reservations->sum('quantity');

        // 上限・残数
        $limit = (int) ($day->capacity ?? 0);
        $remaining = max($limit - $totalQty, 0);

        // 受取済み個数
        $picked = (int) $reservations->whereNotNull('picked_up_at')->sum('quantity');

        // 自分の予約
        $myReservation = null;
        if ($request->user()) {
            $myReservation = $reservations->firstWhere('user_id', $request->user()->id);
        }

        // 受取スロット生成
        $slots = $this->buildPickupSlots(
            $day->pickup_start,
            $day->pickup_end,
            (int) ($eventModel->slot_minutes ?? 10)
        );

        return view('day.show', [
            'org'           => $orgModel,
            'event'         => $eventModel,
            'day'           => $day,
            'slots'         => $slots,
            'limit'         => $limit,
            'totalQty'      => $totalQty,
            'remaining'     => $remaining,
            'picked'        => $picked,
            'myReservation' => $myReservation,
        ]);
    }

    private function buildPickupSlots(?string $pickupStart, ?string $pickupEnd, int $slotMinutes = 10): array
    {
        if (!$pickupStart || !$pickupEnd || $slotMinutes <= 0) {
            return [];
        }

        $start = Carbon::createFromFormat('H:i:s', $pickupStart);
        $end = Carbon::createFromFormat('H:i:s', $pickupEnd);

        if ($start->gte($end)) {
            return [];
        }

        $slots = [];

        while ($start->lt($end)) {
            $from = $start->copy();
            $to = $start->copy()->addMinutes($slotMinutes);

            if ($to->gt($end)) {
                $to = $end->copy();
            }

            $slots[] = [
                'from' => $from->format('H:i'),
                'to'   => $to->format('H:i'),
            ];

            $start->addMinutes($slotMinutes);
        }

        return $slots;
    }
}