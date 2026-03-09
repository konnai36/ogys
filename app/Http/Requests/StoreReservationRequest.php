<?php

namespace App\Http\Requests;

use App\Models\EventDay;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pickup_time' => ['required', 'date_format:H:i'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $event = $this->route('event');
            $date = $this->route('date');

            if (!$event || !$date || !$this->pickup_time) {
                return;
            }

            $eventModel = $this->attributes->get('event');
            if (!$eventModel) {
                return;
            }

            $day = EventDay::where('event_id', $eventModel->id)
                ->where('date', $date)
                ->first();

            if (!$day || !$day->pickup_start || !$day->pickup_end) {
                return;
            }

            $slotMinutes = (int) ($eventModel->slot_minutes ?? 10);

            $start = Carbon::createFromFormat('H:i:s', $day->pickup_start);
            $end = Carbon::createFromFormat('H:i:s', $day->pickup_end);
            $pickup = Carbon::createFromFormat('H:i', $this->pickup_time);

            // 範囲外チェック
            if ($pickup->lt($start) || $pickup->gte($end)) {
                $validator->errors()->add('pickup_time', '受取時間が受付時間外です。');
                return;
            }

            // 刻み幅チェック
            $diff = $start->diffInMinutes($pickup);
            if ($diff % $slotMinutes !== 0) {
                $validator->errors()->add('pickup_time', "受取時間は{$slotMinutes}分単位で指定してください。");
                return;
            }
        });
    }
}