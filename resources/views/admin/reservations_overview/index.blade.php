<x-ogys-layout
    orgSlug="admin"
    eventSlug="reservations-overview"
    orgName="管理画面"
    title="予約俯瞰"
    subtitle="団体・イベントごとの全予約一覧"
>
    <div class="ogys-wrap">

        <div class="toolbar">
            <button type="button" id="js-toggle-all" class="toolbar-btn">
                ▼ 全部開く
            </button>
        </div>

        @foreach($grouped as $groupKey => $reservations)
            @php
                $first = $reservations->first();
                $org = $first?->eventDay?->event?->organization;
                $event = $first?->eventDay?->event;

                $dateGroups = $reservations
                    ->groupBy(function ($r) {
                        return $r->eventDay?->date
                            ? \Carbon\Carbon::parse($r->eventDay->date)->format('Y-m-d')
                            : '日付未設定';
                    })
                    ->sortKeys();
            @endphp

            <section class="info-card">
                <h2 class="info-heading">
                    {{ $org?->name ?? '団体未設定' }}
                    <span class="heading-sep">／</span>
                    {{ $event?->name ?? 'イベント未設定' }}
                </h2>

                <div class="summary-line">
                    件数: {{ $reservations->count() }} 件
                </div>

                @foreach($dateGroups as $date => $rows)
                    @php
                        $dateObj = $date !== '日付未設定' ? \Carbon\Carbon::parse($date) : null;

                        $dateLabel = $dateObj
                            ? $dateObj->format('n/j') . '(' . ['日','月','火','水','木','金','土'][$dateObj->dayOfWeek] . ')'
                            : $date;

                        $capacity = (int)($rows->first()?->eventDay?->capacity ?? 0);
                        $reserved = (int)$rows->sum('quantity');
                        $free = max($capacity - $reserved, 0);

                        $den = max($capacity, 1);
                        $reservedPct = round(($reserved / $den) * 100, 2);

                        $sortedRows = $rows->sortBy(function ($r) {
                            return $r->pickup_time ? substr((string)$r->pickup_time, 0, 5) : '99:99';
                        });

                        $isFull = $free <= 0;
                        $isFewLeft = $free > 0 && $free <= 5;
                    @endphp

                    <details class="day-card js-day-card">
                        <summary class="day-head">
                            <div class="day-top">
                                <div class="day-title-wrap">
                                    <div class="day-title-line">
                                        <div class="day-title">{{ $dateLabel }}</div>

                                        @if($isFull)
                                            <span class="day-badge day-badge-full">受付終了</span>
                                        @elseif($isFewLeft)
                                            <span class="day-badge day-badge-few">残り少</span>
                                        @endif
                                    </div>

                                    <div class="day-stats">
                                        <span>予定{{ $capacity }}</span>
                                        <span> / 予約{{ $reserved }}</span>
                                        <span class="free-count">
                                            /
                                            @if($isFull)
                                                受付終了
                                            @else
                                                あと{{ $free }}
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <div class="day-toggle-label">開閉</div>
                            </div>

                            <div class="bar" aria-label="予約状況">
                                <div class="bar-inner">
                                    <div class="seg-reserved" style="width: {{ $reservedPct }}%"></div>
                                </div>
                            </div>
                        </summary>

                        <div class="card-body">
                            <div class="table-wrap">
                                <table class="overview-table">
                                    <thead>
                                        <tr>
                                            <th>名前</th>
                                            <th>時間</th>
                                            <th>個数</th>
                                            <th>コメント</th>
                                            <th>受取</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($sortedRows as $r)
                                            <tr>
                                                <td>{{ $r->name ?: ($r->user?->name ?? '-') }}</td>
                                                <td>{{ $r->pickup_time ? substr((string)$r->pickup_time, 0, 5) : '-' }}</td>
                                                <td>{{ $r->quantity }}</td>
                                                <td class="comment-cell">{{ $r->note ?: '-' }}</td>
                                                <td>
                                                    @if($r->picked_up_at)
                                                        <span class="badge badge-done">済</span>
                                                    @else
                                                        <span class="badge badge-wait">未</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach

                                        @if($sortedRows->isEmpty())
                                            <tr>
                                                <td colspan="5" class="empty-cell">予約データがありません。</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </details>
                @endforeach
            </section>
        @endforeach

        @if($grouped->isEmpty())
            <section class="info-card">
                <h2 class="info-heading">予約俯瞰</h2>
                <div class="empty-cell">予約データがありません。</div>
            </section>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('js-toggle-all');
            const cards = Array.from(document.querySelectorAll('.js-day-card'));

            function refreshToggleLabel() {
                const allOpen = cards.length > 0 && cards.every(card => card.open);
                toggleBtn.textContent = allOpen ? '▲ 全部閉じる' : '▼ 全部開く';
            }

            toggleBtn.addEventListener('click', function () {
                const allOpen = cards.length > 0 && cards.every(card => card.open);

                cards.forEach(card => {
                    card.open = !allOpen;
                });

                refreshToggleLabel();
            });

            cards.forEach(card => {
                card.addEventListener('toggle', refreshToggleLabel);
            });

            refreshToggleLabel();
        });
    </script>

    <style>
        :root{
            --ogys-bg:#f6f4f7;
            --ogys-card:#ffffff;
            --ogys-text:#141414;
            --ogys-muted:#6f6f73;
            --ogys-line:#ddd7dd;
            --ogys-shadow:0 1px 2px rgba(0,0,0,.04);
            --ogys-radius:14px;
            --ogys-bar:#f1c40f;
            --ogys-bar-line:#d8d8dc;
        }

        .ogys-wrap{
            padding:8px 10px 18px;
            min-height:100%;
            background:var(--ogys-bg);
            box-sizing:border-box;
        }

        .toolbar{
            margin-bottom:12px;
        }

        .toolbar-btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-height:36px;
            padding:0 14px;
            border:1px solid var(--ogys-line);
            border-radius:10px;
            background:#fff;
            color:var(--ogys-text);
            font-size:13px;
            font-weight:800;
            cursor:pointer;
            box-shadow:var(--ogys-shadow);
        }

        .info-card{
            margin-bottom:14px;
            padding:12px;
            border:1px solid var(--ogys-line);
            border-radius:var(--ogys-radius);
            background:var(--ogys-card);
            box-shadow:var(--ogys-shadow);
        }

        .info-heading{
            margin:0 0 8px;
            font-size:18px;
            line-height:1.3;
            font-weight:800;
            color:var(--ogys-text);
        }

        .heading-sep{
            color:var(--ogys-muted);
            font-weight:600;
        }

        .summary-line{
            margin-bottom:10px;
            font-size:12px;
            color:var(--ogys-muted);
            font-weight:700;
        }

        .day-card{
            border:1px solid var(--ogys-line);
            border-radius:12px;
            background:#fff;
            overflow:hidden;
            box-shadow:var(--ogys-shadow);
        }

        .day-card + .day-card{
            margin-top:10px;
        }

        .day-head{
            list-style:none;
            cursor:pointer;
            padding:10px 12px;
            background:#fafafa;
        }

        .day-head::-webkit-details-marker{
            display:none;
        }

        .day-top{
            display:flex;
            align-items:flex-start;
            justify-content:space-between;
            gap:8px;
            margin-bottom:6px;
        }

        .day-title-wrap{
            min-width:0;
            flex:1 1 auto;
        }

        .day-title-line{
            display:flex;
            align-items:center;
            gap:8px;
            flex-wrap:wrap;
        }

        .day-title{
            font-size:15px;
            font-weight:800;
            line-height:1.1;
            letter-spacing:-.01em;
            color:var(--ogys-text);
        }

        .day-stats{
            margin-top:4px;
            font-size:12px;
            line-height:1.2;
            color:var(--ogys-muted);
        }

        .free-count{
            font-weight:800;
            color:#5f6f64;
        }

        .day-toggle-label{
            flex-shrink:0;
            font-size:11px;
            color:var(--ogys-muted);
            font-weight:700;
            line-height:1;
        }

        .day-badge{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-height:18px;
            padding:0 6px;
            border-radius:999px;
            font-size:10px;
            font-weight:700;
            line-height:1;
            white-space:nowrap;
        }

        .day-badge-full{
            color:#9a9aa0;
            background:#f5f5f6;
        }

        .day-badge-few{
            color:#7c6a16;
            background:#fff0ad;
        }

        .bar{
            height:14px;
            overflow:hidden;
            border:1px solid var(--ogys-bar-line);
            border-radius:999px;
            background:
                repeating-linear-gradient(
                    45deg,
                    #fff,
                    #fff 6px,
                    #f2f2f4 6px,
                    #f2f2f4 12px
                );
        }

        .bar-inner{
            display:flex;
            height:100%;
            width:100%;
        }

        .seg-reserved{
            height:100%;
            background:var(--ogys-bar);
            flex-shrink:0;
        }

        .card-body{
            padding:12px;
            border-top:1px solid var(--ogys-line);
            background:#fff;
        }

        .table-wrap{
            overflow-x:auto;
        }

        .overview-table{
            width:100%;
            border-collapse:collapse;
            font-size:12px;
            background:#fff;
        }

        .overview-table th,
        .overview-table td{
            border-bottom:1px solid #eee;
            padding:8px 6px;
            text-align:left;
            vertical-align:top;
        }

        .overview-table th{
            font-weight:800;
            color:var(--ogys-text);
            background:#fafafa;
            white-space:nowrap;
        }

        .comment-cell{
            min-width:180px;
            white-space:normal;
            word-break:break-word;
            color:#444;
        }

        .badge{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-width:28px;
            min-height:20px;
            padding:0 8px;
            border-radius:999px;
            font-size:11px;
            font-weight:800;
            line-height:1;
            white-space:nowrap;
        }

        .badge-done{
            background:#e8f7ed;
            color:#2f6d45;
        }

        .badge-wait{
            background:#f2f2f4;
            color:#6f6f73;
        }

        .empty-cell{
            text-align:center;
            color:var(--ogys-muted);
            padding:16px 8px;
            font-size:13px;
        }

        @media (max-width: 380px){
            .ogys-wrap{
                padding:7px 8px 14px;
            }

            .toolbar-btn{
                min-height:34px;
                font-size:12px;
                padding:0 12px;
            }

            .overview-table{
                font-size:11px;
            }

            .overview-table th,
            .overview-table td{
                padding:6px 5px;
            }

            .day-title{
                font-size:14px;
            }
        }
    </style>
</x-ogys-layout>