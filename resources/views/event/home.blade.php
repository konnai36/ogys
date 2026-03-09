{{-- resources/views/event/home.blade.php --}}
<x-ogys-layout
    orgSlug="{{ $org->slug }}"
    eventSlug="{{ $event->slug }}"
    orgName="{{ $org->name }}"
    title="{{ $event->name }}"
    subtitle="2026年春休み分"
    now="{{ $nowJst }}"
>
    <div class="ogys-wrap">
        <section class="legend" aria-label="凡例">
            <div class="legend-item">
                <span class="legend-color legend-me"></span>
                <span>赤: 自分</span>
            </div>
            <div class="legend-item">
                <span class="legend-color legend-other"></span>
                <span>黄: 他の人</span>
            </div>
            <div class="legend-item">
                <span class="legend-color legend-free"></span>
                <span>白: 空き</span>
            </div>
        </section>

        <section class="days">
            @foreach($days as $d)
                @php
                    $dObj = \Carbon\Carbon::parse($d['date']);
                    $dateLabel = $dObj->format('n/j') . '(' . $d['wday'] . ')';

                    $cap = (int) ($d['capacity'] ?? 0);
                    $reservedTotal = (int) ($d['reserved_total'] ?? 0);
                    $reservedMe = (int) ($d['reserved_me'] ?? 0);
                    $reservedOther = (int) ($d['reserved_other'] ?? 0);
                    $free = (int) ($d['free'] ?? max($cap - $reservedTotal, 0));

                    $hasMe = (bool) ($d['has_me'] ?? false);
                    $isOpen = (bool) ($d['is_open'] ?? false);
                    $canNewReserve = $isOpen && $free > 0;
                    $isAcceptingNew = $isOpen && $free > 0;

                    $myQty = (int) ($d['my_quantity'] ?? 0);
                    $pickup = !empty($d['my_pickup_time']) ? substr((string) $d['my_pickup_time'], 0, 5) : null;
                    $note = trim((string) ($d['my_note'] ?? ''));

                    if ($hasMe) {
                        if ($pickup) {
                            $mySummary = $pickup . 'に' . $myQty . '個受取予定';
                        } else {
                            $mySummary = $myQty . '個予約済';
                        }
                    } else {
                        $mySummary = null;
                    }

                    $pickupStart = !empty($d['pickup_start']) ? substr((string) $d['pickup_start'], 0, 5) : null;
                    $pickupEnd = !empty($d['pickup_end']) ? substr((string) $d['pickup_end'], 0, 5) : null;

                    $pickupRange = null;
                    if ($pickupStart && $pickupEnd) {
                        $pickupRange = '' . $pickupStart . '～' . $pickupEnd;
                    } elseif ($pickupStart) {
                        $pickupRange = '' . $pickupStart . '～';
                    } elseif ($pickupEnd) {
                        $pickupRange = '～' . $pickupEnd;
                    }

                    $den = max($cap, 1);
                    $otherPct = round(($reservedOther / $den) * 100, 2);
                    $mePct = round(($reservedMe / $den) * 100, 2);

                    $isToday = $dObj->isToday();
                    $isFewLeft = $free > 0 && $free <= 5;

                    $cardClass = 'day-card';
                    if ($isToday) {
                        $cardClass .= ' is-today';
                    } elseif ($isFewLeft) {
                        $cardClass .= ' is-few-left';
                    }

                    $detailUrl = route('eventday.show', [
                        'org' => $org->slug,
                        'event' => $event->slug,
                        'date' => $d['date'],
                    ]);

                    
                @endphp

                <article class="{{ $cardClass }}">
                    <div class="day-head">
                        <div class="day-date-wrap">
                            <div class="day-date-main">
                                <div class="day-date-line">
                                    <div class="day-date">{{ $dateLabel }}</div>

                                @if($pickupRange)
                                    <div class="day-pickup-range">{{ $pickupRange }}</div>
                                @endif 

                                    @if($isToday)
                                        <span class="day-badge day-badge-today">今日</span>
                                    @elseif($isFewLeft)
                                        <span class="day-badge day-badge-few">残り少</span>
                                    @endif
                                </div>

                            </div>
                        </div>

                        <div class="day-status {{ $isAcceptingNew ? 'open' : 'closed' }}">
                            {{ $isAcceptingNew ? '受付中' : '受付終了' }}
                        </div>
                    </div>

                    <div class="bar" aria-label="予約状況">
                        <div class="bar-inner">
                            <div class="seg-other" style="width: {{ $otherPct }}%"></div>
                            <div class="seg-me" style="width: {{ $mePct }}%"></div>
                        </div>
                    </div>

                    <div class="day-body">
                        <div class="day-meta">
                            <div class="day-stats">
                                <span>予定{{ $cap }}</span>
                                <span> / 予約{{ $reservedTotal }}</span>
                                <span class="free-count"> /
                                    @if($free <= 0)
                                        受付終了
                                    @elseif($isToday)
                                        今日あと {{ $free }} 個
                                    @else
                                        あと {{ $free }} 個
                                    @endif
                                </span>
                            </div>

                            @if($mySummary)
                                <div class="my-info">
                                    {{ $mySummary }}
                                </div>
                            @endif

                            @if($note !== '')
                                <div class="my-note">
                                    メモ: {{ $note }}
                                </div>
                            @endif
                        </div>

                        <div class="day-actions side">
                            @if($hasMe)
                                <a class="btn btn-secondary" href="{{ $detailUrl }}">
                                    内容確認
                                </a>
                            @elseif($canNewReserve)
                                <a class="btn btn-primary" href="{{ $detailUrl }}">
                                    予約する
                                </a>
                            @else
                                <a class="btn btn-outline" href="{{ $detailUrl }}">
                                    詳細を見る
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        <section class="info-box caution-box">
            <h2 class="info-title">ご確認ください</h2>
            <ul class="caution-list">
                <li>受け取り場所は、<a href="https://maps.app.goo.gl/FZHT31mRakAdF3zp7"> けやきが丘住宅集会所 </a> です。お時間に来てください。</li>
                <li>このお弁当は無料でお渡しします。</li>
                <li>数量には限りがあります。予定数に達した日から受付終了となります。</li>
                <li>受取後は2時間以内を目安にお召し上がりください。</li>
                <li>可能であれば、食べる前に電子レンジで温めてください。</li>
                <li>箸・個別袋などは原則付いていません。</li>
            </ul>
        </section>

                <div class="info-link">
            本取り組みの詳細については
            <a href="{{ route('event.info', [$org->slug, $event->slug]) }}">
                こちらをご覧ください
            </a>
        </div>

        <!--
        <footer class="site-footer">
            <div class="footer-title">主催: {{ $org->name }}</div>
            <div class="footer-text">
                地域のつながりを大切にしながら、子どもたちとご家庭を応援する活動を行っています。
            </div>
        </footer>
-->
    </div>

    <style>
        .info-link{
    margin-top:14px;
    font-size:12px;
    text-align:center;
    color:#666;
}

.info-link a{
    color:#2b6cb0;
    text-decoration:none;
    font-weight:600;
}

.info-link a:hover{
    text-decoration:underline;
}
        :root {
            --ogys-bg: #f6f4f7;
            --ogys-card: #ffffff;
            --ogys-text: #141414;
            --ogys-muted: #6f6f73;
            --ogys-line: #ddd7dd;

            --ogys-me: #eb4d3d;
            --ogys-other: #f1c40f;
            --ogys-free-line: #d8d8dc;

            --ogys-btn: #62779a;
            --ogys-btn-hover: #566a8a;
            --ogys-btn-secondary: #8a97ad;
            --ogys-btn-secondary-hover: #7b88a0;

            --ogys-accent-soft-2: #fff8ef;
            --ogys-ohsho-soft: #fff1f0;
            --ogys-caution-soft: #f5f5f6;

            --ogys-shadow: 0 1px 2px rgba(0, 0, 0, .04);
            --ogys-radius: 14px;
            --ogys-bar-h: 14px;
            --ogys-btn-h: 34px;
        }

        .ogys-wrap {
            padding: 6px 8px 10px;
            min-height: 100%;
            background: var(--ogys-bg);
            box-sizing: border-box;
        }

        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 10px;
            align-items: center;
            margin-bottom: 6px;
            padding: 6px 8px;
            border: 1px solid var(--ogys-line);
            border-radius: 12px;
            background: var(--ogys-card);
            box-shadow: var(--ogys-shadow);
            font-size: 11px;
            color: var(--ogys-muted);
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            line-height: 1;
        }

        .legend-color {
            width: 14px;
            height: 10px;
            border-radius: 999px;
            border: 1px solid #ccc;
            flex-shrink: 0;
        }

        .legend-me {
            background: var(--ogys-me);
            border-color: var(--ogys-me);
        }

        .legend-other {
            background: var(--ogys-other);
            border-color: var(--ogys-other);
        }

        .legend-free {
            border-color: var(--ogys-free-line);
            background:
                repeating-linear-gradient(45deg,
                    #fff,
                    #fff 6px,
                    #f2f2f4 6px,
                    #f2f2f4 12px);
        }

        .days {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .day-card {
            padding: 8px 10px 8px;
            border: 1px solid var(--ogys-line);
            border-radius: var(--ogys-radius);
            background: var(--ogys-card);
            box-shadow: var(--ogys-shadow);
        }

        .day-card.is-today {
            position: relative;
            border-color: #efc27a;
            background: #fffaf3;
        }

        .day-card.is-today::before {
            content: "";
            position: absolute;
            top: 8px;
            bottom: 8px;
            left: 0;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background: #f0b56a;
        }

        .day-card.is-few-left {
            position: relative;
            border-color: #e7d89d;
            background: #fffdf3;
        }

        .day-card.is-few-left::before {
            content: "";
            position: absolute;
            top: 8px;
            bottom: 8px;
            left: 0;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background: #e8cf68;
        }

        .day-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 6px;
        }

        .day-date-wrap {
            min-width: 0;
            flex: 1 1 auto;
        }

        .day-date-line {
            display: flex;
            align-items: center;
            gap: 6px;
            min-width: 0;
        }

        .day-date {
            font-size: 15px;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -.01em;
            color: var(--ogys-text);
        }

        .day-pickup-range {
            margin-top: 2px;
            font-size: 11px;
            line-height: 1.2;
            color: var(--ogys-muted);
            word-break: break-word;
        }

        .day-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 18px;
            padding: 0 6px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            line-height: 1;
            white-space: nowrap;
        }

        .day-badge-today {
            color: #8c5a10;
            background: #ffe6bf;
        }

        .day-badge-few {
            color: #7c6a16;
            background: #fff0ad;
        }

        .day-status {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 20px;
            padding: 0 8px;
            border-radius: 999px;
            border: 1px solid var(--ogys-line);
            background: #fff;
            font-size: 11px;
            font-weight: 600;
            color: var(--ogys-muted);
            line-height: 1;
        }

        .day-status.open {
            color: #555;
        }

        .day-status.closed {
            color: #9a9aa0;
            background: #f5f5f6;
        }

        .bar {
            height: var(--ogys-bar-h);
            margin-bottom: 4px;
            overflow: hidden;
            border: 1px solid var(--ogys-free-line);
            border-radius: 999px;
            background:
                repeating-linear-gradient(45deg,
                    #fff,
                    #fff 6px,
                    #f2f2f4 6px,
                    #f2f2f4 12px);
        }

        .bar-inner {
            display: flex;
            height: 100%;
            width: 100%;
        }

        .seg-other {
            height: 100%;
            background: var(--ogys-other);
            flex-shrink: 0;
        }

        .seg-me {
            height: 100%;
            background: var(--ogys-me);
            flex-shrink: 0;
        }

        .day-body {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .day-meta {
            min-width: 0;
            flex: 1 1 auto;
        }

        .day-stats {
            margin-bottom: 2px;
            font-size: 12px;
            line-height: 1.2;
            color: var(--ogys-muted);
        }

        .free-count {
            font-weight: 800;
            color: #5f6f64;
        }

        .day-card.is-few-left .free-count {
            color: #8a7414;
        }

        .day-card.is-today .free-count {
            color: #9a6419;
        }

        .my-info {
            margin-bottom: 1px;
            font-size: 13px;
            line-height: 1.2;
            font-weight: 700;
            color: var(--ogys-text);
            word-break: break-word;
        }

        .my-note {
            font-size: 11px;
            line-height: 1.25;
            color: var(--ogys-muted);
            white-space: normal;
            word-break: break-word;
        }

        .day-actions.side {
            flex: 0 0 auto;
            align-self: center;
            margin-top: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: var(--ogys-btn-h);
            padding: 0 12px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: -.01em;
            line-height: 1;
            width: auto;
            min-width: 88px;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--ogys-btn);
            color: #ffffff;
            box-shadow: inset 0 -1px 0 rgba(255, 255, 255, .10);
        }

        .btn-primary:hover {
            background: var(--ogys-btn-hover);
        }

        .btn-secondary {
            background: var(--ogys-btn-secondary);
            color: #ffffff;
            box-shadow: inset 0 -1px 0 rgba(255, 255, 255, .10);
        }

        .btn-secondary:hover {
            background: var(--ogys-btn-secondary-hover);
        }

        .btn-outline {
            background: #fff;
            color: var(--ogys-muted);
            border: 1px solid var(--ogys-line);
            box-shadow: none;
        }

        .btn-outline:hover {
            background: #f8f8fa;
        }

        .info-box {
            margin-top: 8px;
            padding: 9px 10px;
            border: 1px solid var(--ogys-line);
            border-radius: 14px;
            box-shadow: var(--ogys-shadow);
        }

        .caution-box {
            background: var(--ogys-caution-soft);
        }

        .info-title {
            margin: 0 0 4px;
            font-size: 12px;
            line-height: 1.2;
            font-weight: 800;
            color: var(--ogys-text);
        }

        .caution-list {
            margin: 0;
            padding-left: 1.2em;
            font-size: 11px;
            line-height: 1.5;
            color: #5f5f64;
        }

        .site-footer {
            margin-top: 12px;
            padding: 10px 4px 2px;
            border-top: 1px solid #ddd7dd;
            text-align: center;
        }

        .footer-title {
            font-size: 12px;
            font-weight: 700;
            color: #444;
        }

        .footer-text {
            margin-top: 3px;
            font-size: 10px;
            line-height: 1.35;
            color: #7a7a80;
        }

        @media (max-width: 380px) {
            .ogys-wrap {
                padding: 5px 7px 9px;
            }

            .legend {
                font-size: 10px;
                padding: 5px 7px;
            }

            .day-card {
                padding: 7px 9px;
            }

            .day-date {
                font-size: 14px;
            }

            .day-pickup-range {
                font-size: 10px;
            }

            .day-stats {
                font-size: 11px;
            }

            .my-info {
                font-size: 12px;
            }

            .my-note {
                font-size: 10px;
            }

            .btn {
                min-height: 32px;
                min-width: 82px;
                font-size: 12px;
                padding: 0 10px;
            }

            .info-title {
                font-size: 11px;
            }

            .caution-list {
                font-size: 10px;
            }

            .footer-title {
                font-size: 11px;
            }

            .footer-text {
                font-size: 9px;
            }
        }
    </style>
</x-ogys-layout>