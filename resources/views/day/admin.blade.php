{{-- resources/views/day/admin.blade.php --}}
@php
    $dateParam = \Carbon\Carbon::parse($day->date)->format('Y-m-d');
    $dayLabel = \Carbon\Carbon::parse($day->date)->format('n/j') . '(' . \Carbon\Carbon::parse($day->date)->isoFormat('ddd') . ')';

    $pickupStart = !empty($day->pickup_start) ? \Carbon\Carbon::parse($day->pickup_start)->format('H:i') : null;
    $pickupEnd = !empty($day->pickup_end) ? \Carbon\Carbon::parse($day->pickup_end)->format('H:i') : null;

    $pickupRange = null;
    if ($pickupStart && $pickupEnd) {
        $pickupRange = $pickupStart . '～' . $pickupEnd;
    } elseif ($pickupStart) {
        $pickupRange = $pickupStart . '～';
    } elseif ($pickupEnd) {
        $pickupRange = '～' . $pickupEnd;
    }

    $subtitleText = $pickupRange
        ? $dayLabel . '　受取可能時間: ' . $pickupRange
        : $dayLabel;
@endphp

<x-ogys-layout
    mode="admin"
    orgSlug="{{ $org->slug }}"
    eventSlug="{{ $event->slug }}"
    orgName="{{ $org->name }}"
    title="{{ $event->name }} 管理"
    subtitle="{{ $subtitleText }}"
    status="{{ $day->is_open ? '受付中' : '受付停止' }}"
    statusClass="{{ $day->is_open ? 'open' : 'closed' }}"
>

    <x-slot:footer>
        <div class="footer-actions">
            <a class="footer-btn" href="{{ route('eventday.show', [
                'org' => $org->slug,
                'event' => $event->slug,
                'date' => $dateParam,
            ]) }}">
                予約画面
            </a>

            <a class="footer-btn footer-btn-admin" href="{{ route('event.home', [
                'org' => $org->slug,
                'event' => $event->slug,
            ]) }}">
                一覧
            </a>
        </div>
    </x-slot:footer>

    <div class="ogys-wrap">
        @if (session('status'))
            <div class="flash-success">
                {{ session('status') }}
            </div>
        @endif

        <section class="summary-card">
            <h2 class="section-title">本日の状況</h2>
            <div class="summary-grid">
                <div class="summary-item">
                    <div class="summary-label">配布上限</div>
                    <div class="summary-value">{{ $limit }}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">予約合計</div>
                    <div class="summary-value">{{ $totalQty }}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">未渡し</div>
                    <div class="summary-value">{{ $remaining }}</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">受取済</div>
                    <div class="summary-value">{{ $picked }}</div>
                </div>
            </div>
        </section>

        <section class="list-card">
            <div class="list-head">
                <h2 class="section-title">予約一覧</h2>
                <div class="list-count">{{ $reservations->count() }}件</div>
            </div>

            @if ($reservations->isEmpty())
                <div class="empty-box">予約はまだありません。</div>
            @else
                <div class="table-scroll">
                    <table class="reservation-table">
                        <thead>
                            <tr>
                                <th class="col-pickup-time">受取</th>
                                <th class="col-name">名前</th>
                                <th class="col-qty ta-right">個数</th>
                                <th class="col-action">受取済</th>
                                <th class="col-picked-at">受取時間</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reservations as $r)
                                <tr>
                                    <td class="col-pickup-time">
                                        {{ \Carbon\Carbon::parse($r->pickup_time)->format('H:i') }}
                                    </td>

                                    <td class="col-name">
                                        <div class="res-name">{{ $r->name }}</div>
                                        @if (!empty($r->note))
                                            <div class="res-note">メモ: {{ $r->note }}</div>
                                        @endif
                                    </td>

                                    <td class="col-qty ta-right">
                                        {{ $r->quantity }}
                                    </td>

                                    <td class="col-action">
                                        <form method="POST" action="{{ route('reserve.togglePickup', [
                                            'org' => $org->slug,
                                            'event' => $event->slug,
                                            'date' => $dateParam,
                                            'reservation' => $r->id
                                        ]) }}" class="pickup-form">
                                            @csrf

                                            <input type="hidden" name="redirect_to" value="admin">

                                            @if ($r->picked_up_at)
                                                <button type="submit" class="btn btn-admin-subtle">取消</button>
                                            @else
                                                <button type="submit" class="btn btn-admin">受取</button>
                                            @endif
                                        </form>
                                    </td>

                                    <td class="col-picked-at">
                                        <div class="picked-time {{ $r->picked_up_at ? 'is-visible' : 'is-empty' }}">
                                            @if ($r->picked_up_at)
                                                ✅ {{ \Carbon\Carbon::parse($r->picked_up_at)->format('H:i') }}
                                            @else
                                                &nbsp;
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="bottom-links">
            <a class="back-link-bottom" href="{{ route('eventday.show', [
                'org' => $org->slug,
                'event' => $event->slug,
                'date' => $dateParam,
            ]) }}">
                ← 予約画面へ戻る
            </a>

            <a class="back-link-bottom" href="{{ route('event.home', [
                'org' => $org->slug,
                'event' => $event->slug,
            ]) }}">
                ← 一覧へ戻る
            </a>
        </div>
    </div>


    <style>
        :root{
            --ogys-bg:#f6f4f7;
            --ogys-card:#fff;
            --ogys-text:#141414;
            --ogys-muted:#6f6f73;
            --ogys-line:#ddd7dd;
            --ogys-shadow:0 1px 2px rgba(0,0,0,.04);
            --ogys-radius:14px;

            --ogys-admin:#3f7c67;
            --ogys-admin-hover:#356b59;
            --ogys-admin-soft:#eef8f4;
            --ogys-admin-line:#cfe3da;
            --ogys-admin-text:#315f50;
        }

        .ogys-wrap{
            padding:8px 10px 18px;
            min-height:100%;
            background:var(--ogys-bg);
            box-sizing:border-box;
        }

        .flash-success{
            margin-bottom:10px;
            padding:10px 12px;
            border-radius:12px;
            border:1px solid #cce6d5;
            background:#eef8f1;
            color:#3d8b5a;
            box-shadow:var(--ogys-shadow);
            font-size:12px;
            line-height:1.45;
        }

        .summary-card,.list-card{
            margin-bottom:10px;
            padding:10px 12px;
            border:1px solid var(--ogys-line);
            border-radius:var(--ogys-radius);
            background:var(--ogys-card);
            box-shadow:var(--ogys-shadow);
        }

        .section-title{
            margin:0 0 10px;
            font-size:15px;
            font-weight:800;
            color:var(--ogys-text);
        }

        .summary-grid{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:8px;
        }

        .summary-item{
            padding:8px;
            border:1px solid var(--ogys-line);
            border-radius:12px;
            background:#fafafa;
        }

        .summary-label{
            font-size:11px;
            color:var(--ogys-muted);
            margin-bottom:3px;
        }

        .summary-value{
            font-size:18px;
            font-weight:800;
            color:var(--ogys-text);
        }

        .list-head{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:8px;
            margin-bottom:8px;
        }

        .list-count{
            font-size:11px;
            color:var(--ogys-muted);
            font-weight:700;
        }

        .empty-box{
            padding:12px;
            border:1px dashed var(--ogys-line);
            border-radius:10px;
            background:#fafafa;
            color:var(--ogys-muted);
            font-size:12px;
        }

        .table-scroll{
            overflow-x:auto;
        }

        .reservation-table{
            width:100%;
            min-width:360px;
            border-collapse:collapse;
            font-size:12px;
            background:#fff;
            table-layout:auto;
        }

        .reservation-table th,
        .reservation-table td{
            border:1px solid var(--ogys-line);
            padding:6px 8px;
            white-space:nowrap;
        }

        .reservation-table th{
            background:#fafafa;
            text-align:left;
            font-weight:800;
            vertical-align:middle;
        }

        .reservation-table td{
            vertical-align:middle;
        }

        .col-name{
            vertical-align:top !important;
            white-space:normal;
            width:100%;
        }

        .col-pickup-time{
            text-align:center;
            vertical-align:middle;
        }

        .col-qty{
            text-align:right;
            vertical-align:middle;
        }

        .col-action,
        .col-picked-at{
            text-align:center;
            vertical-align:middle;
        }

        .ta-right{
            text-align:right;
        }

        .res-name{
            font-weight:700;
            color:var(--ogys-text);
        }

        .res-note{
            margin-top:2px;
            white-space:normal;
            font-size:11px;
            line-height:1.3;
            color:var(--ogys-muted);
        }

        .pickup-form{
            margin:0;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-height:34px;
            min-width:44px;
            padding:0 12px;
            border:none;
            border-radius:10px;
            font-size:12px;
            font-weight:800;
            cursor:pointer;
            color:#fff;
            line-height:1;
        }

        .btn-admin{
            background:var(--ogys-admin);
            color:#fff;
        }

        .btn-admin:hover{
            background:var(--ogys-admin-hover);
        }

        .btn-admin-subtle{
            background:#93a1b0;
            color:#fff;
        }

        .btn-admin-subtle:hover{
            background:#8391a0;
        }

        .picked-time{
            min-height:14px;
            font-size:11px;
            line-height:14px;
            white-space:nowrap;
            text-align:center;
        }

        .picked-time.is-empty{
            visibility:hidden;
        }

        .picked-time.is-visible{
            color:var(--ogys-muted);
        }

        .bottom-links{
            display:flex;
            flex-direction:column;
            gap:8px;
            margin-top:8px;
        }

        .back-link-bottom{
            display:flex;
            align-items:center;
            justify-content:center;
            min-height:38px;
            border:1px solid var(--ogys-line);
            border-radius:10px;
            background:#fff;
            color:var(--ogys-muted);
            text-decoration:none;
            font-size:13px;
            font-weight:700;
            box-shadow:var(--ogys-shadow);
        }
    </style>
</x-ogys-layout>