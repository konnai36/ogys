{{-- resources/views/day/show.blade.php --}}
@php
    $isEdit = !is_null($myReservation);
    $dateParam = \Carbon\Carbon::parse($day->date)->format('Y-m-d');
    
    $formAction = $isEdit
        ? route('reserve.update', [
            'org' => $org->slug,
            'event' => $event->slug,
            'date' => $dateParam,
            'reservation' => $myReservation->id,
        ])
        : route('reserve.store', [
            'org' => $org->slug,
            'event' => $event->slug,
            'date' => $dateParam,
        ]);

    $selectedPickupTime = old('pickup_time', $isEdit ? substr((string)$myReservation->pickup_time, 0, 5) : null);
    $selectedQuantity = old('quantity', $isEdit ? $myReservation->quantity : 1);
    $selectedNote = old('note', $isEdit ? $myReservation->note : '');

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

    $limit = $limit ?? ($day->capacity ?? 0);
    $totalQty = $totalQty ?? 0;
    $remaining = $remaining ?? max($limit - $totalQty, 0);
    $maxReservable = $remaining; // 1回の予約で選択可能な最大数（上限20個）

    $canNewReserve = (bool)$day->is_open && $remaining > 0;
    $canEditMine = (bool)$day->is_open && $isEdit;

    // 画面を出せるかどうか
    $isAvailable = $canNewReserve || $canEditMine;

    // 右上ステータスは「新規受付できるか」で判定
    $statusText = $canNewReserve ? '受付中' : '受付終了';
    $statusClass = $canNewReserve ? 'open' : 'closed';

    $subtitleText = $pickupRange
        ? $dayLabel . '　受取可能時間: ' . $pickupRange
        : $dayLabel;

   


@endphp
    
<x-ogys-layout
    orgSlug="{{ $org->slug }}"
    eventSlug="{{ $event->slug }}"
    orgName="{{ $org->name }}"
    title="{{ $event->name }}"
    subtitle="{{ $subtitleText }}"
    status="{{ $statusText }}"
    statusClass="{{ $statusClass }}"
>
 
    <x-slot:footer>
        <div class="footer-actions">
            <a class="footer-btn" href="{{ route('event.home', ['org' => $org->slug, 'event' => $event->slug]) }}">
                一覧へ戻る
            </a>

            @if(auth()->check() && auth()->user()->is_admin)
                <a class="footer-btn footer-btn-admin" href="{{ route('eventday.admin', [
                    'org' => $org->slug,
                    'event' => $event->slug,
                    'date' => $dateParam,
                ]) }}">
                    管理画面
                </a>
            @endif
        </div>
    </x-slot:footer>
    
    <div class="ogys-wrap">
        @if (session('status'))
            <div class="flash-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="flash-error">
                <div class="flash-error-title">入力内容をご確認ください</div>
                <ul class="flash-error-list">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="form-card">
            <h2 class="section-title">
                {{ $isEdit ? '予約内容を変更する' : '予約する' }}
            </h2>

            @if ($isEdit)
                <div class="my-reservation-box">
                    <div class="my-reservation-title">現在の予約</div>
                    <div class="my-reservation-main">
                        {{ substr((string)$myReservation->pickup_time, 0, 5) }} ／ {{ $myReservation->quantity }}個
                    </div>
                    @if(!empty($myReservation->note))
                        <div class="my-reservation-note">メモ: {{ $myReservation->note }}</div>
                    @endif
                </div>
            @endif

            @if ($isAvailable)
                <form method="POST" action="{{ $formAction }}" id="reservation-form">
                    @csrf
                    @if($isEdit)
                        @method('PUT')
                    @endif

                    <div class="form-section">
<!--                        
                                            <div class="remaining-info">
                        残り <strong>{{ $maxReservable }}</strong> 個
                    </div>
-->
                        <div class="form-label">受取時間</div>
                        <div class="slot-list">
                            @foreach ($slots as $slot)
                                @php $value = $slot['from']; @endphp
                                <label class="slot-item">
                                    <input
                                        type="radio"
                                        name="pickup_time"
                                        value="{{ $value }}"
                                        {{ $selectedPickupTime === $value ? 'checked' : '' }}
                                        required
                                    >
                                    <span>{{ $slot['from'] }}〜{{ $slot['to'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="form-section">
                        <label class="form-label" for="quantity">個数（弁当）</label>
                        <input
                            id="quantity"
                            class="input-number"
                            type="number"
                            name="quantity"
                            min="1"
                            max="5"
                            value="{{ $selectedQuantity }}"
                        >
                    </div>

                    <div class="form-section">
                        <label class="form-label" for="note">メモ（5分単位などの補足）</label>
                        <textarea
                            id="note"
                            class="textarea"
                            name="note"
                            rows="3"
                        >{{ $selectedNote }}</textarea>
                    </div>
                </form>

                @if($isEdit)
                    <div class="form-actions form-actions-double">
                        <button type="submit" form="reservation-form" class="btn btn-primary">
                            変更する
                        </button>

                        <form method="POST" action="{{ route('reserve.destroy', [
                            'org' => $org->slug,
                            'event' => $event->slug,
                            'date' => $dateParam,
                            'reservation' => $myReservation->id,
                        ]) }}" class="delete-form">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="btn btn-danger"
                                onclick="return confirm('この予約を取消しますか？')"
                            >
                                取消する
                            </button>
                        </form>
                    </div>
                @else
                    <div class="form-actions">
                        <button type="submit" form="reservation-form" class="btn btn-primary btn-block">
                            予約する
                        </button>
                    </div>
                @endif
            @else
                <div class="notice notice-muted">
                    現在、この日の新規予約はできません。
                </div>
            @endif
        </section>

        <div class="bottom-back-wrap">
            <a class="back-link-bottom" href="{{ route('event.home', ['org' => $org->slug, 'event' => $event->slug]) }}">
                ← 一覧へ戻る
            </a>
        </div>

        @if(auth()->check() && auth()->user()->is_admin)
            <div class="admin-link-wrap">
                <a class="admin-link" href="{{ route('eventday.admin', [
                    'org' => $org->slug,
                    'event' => $event->slug,
                    'date' => $dateParam,
                ]) }}">
                    管理画面を開く
                </a>
            </div>
        @endif
    </div>



    <style>
        :root{
            --ogys-bg: #f6f4f7;
            --ogys-card: #ffffff;
            --ogys-text: #141414;
            --ogys-muted: #6f6f73;
            --ogys-line: #ddd7dd;
            --ogys-shadow: 0 1px 2px rgba(0,0,0,.04);

            --ogys-btn: #62779a;
            --ogys-btn-hover: #566a8a;
            --ogys-danger: #b76a6a;
            --ogys-danger-hover: #a85d5d;
            --ogys-danger-bg: #fff1f1;

            --ogys-admin: #3f7c67;
            --ogys-admin-hover: #356b59;
            --ogys-admin-soft: #eef8f4;
            --ogys-admin-line: #cfe3da;
            --ogys-admin-text: #315f50;

            --ogys-radius: 14px;
            --ogys-btn-h: 38px;
        }

        .ogys-wrap{
            padding: 8px 10px 18px;
            min-height: 100%;
            background: var(--ogys-bg);
            box-sizing: border-box;
        }

        .flash-success,
        .flash-error{
            margin-bottom:10px;
            padding:10px 12px;
            border-radius:12px;
            border:1px solid var(--ogys-line);
            background:#fff;
            box-shadow:var(--ogys-shadow);
            font-size:12px;
            line-height:1.45;
        }

        .flash-success{
            color:#3d8b5a;
            background:#eef8f1;
            border-color:#cce6d5;
        }

        .flash-error{
            color:#b04545;
            background:var(--ogys-danger-bg);
            border-color:#f0caca;
        }

        .flash-error-title{
            font-weight:800;
            margin-bottom:4px;
        }

        .flash-error-list{
            margin:0;
            padding-left:1.2em;
        }

        .form-card{
            margin-bottom:12px;
            padding:10px 12px 12px;
            border:1px solid var(--ogys-line);
            border-radius:var(--ogys-radius);
            background:var(--ogys-card);
            box-shadow:var(--ogys-shadow);
        }

        .section-title{
            margin:0 0 10px;
            font-size:15px;
            line-height:1.2;
            font-weight:800;
            color:var(--ogys-text);
        }

        .my-reservation-box{
            margin-bottom:12px;
            padding:10px;
            border:1px solid var(--ogys-line);
            border-radius:12px;
            background:#fafafa;
        }

        .my-reservation-title{
            font-size:11px;
            color:var(--ogys-muted);
            font-weight:700;
            margin-bottom:4px;
        }

        .my-reservation-main{
            font-size:18px;
            font-weight:800;
            color:var(--ogys-text);
            line-height:1.2;
        }

        .my-reservation-note{
            margin-top:4px;
            font-size:11px;
            line-height:1.35;
            color:var(--ogys-muted);
        }

        .form-section{
            margin-bottom:12px;
        }

        .form-label{
            display:block;
            margin-bottom:6px;
            font-size:13px;
            font-weight:800;
            line-height:1.2;
            color:var(--ogys-text);
        }

        .slot-list{
            display:flex;
            flex-direction:column;
            gap:6px;
        }

        .slot-item{
            display:flex;
            align-items:center;
            gap:8px;
            padding:8px 10px;
            border:1px solid var(--ogys-line);
            border-radius:10px;
            background:#fafafa;
            font-size:13px;
            line-height:1.2;
            color:var(--ogys-text);
        }

        .slot-item input[type="radio"]{
            transform:scale(1.05);
            flex-shrink:0;
        }

        .input-number,
        .textarea{
            width:100%;
            box-sizing:border-box;
            border:1px solid var(--ogys-line);
            border-radius:10px;
            background:#fff;
            font-size:14px;
            color:var(--ogys-text);
        }

        .input-number{
            height:40px;
            padding:0 10px;
        }

        .textarea{
            padding:8px 10px;
            resize:vertical;
        }

        .form-actions{
            margin-top:10px;
        }

        .form-actions-double{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:8px;
            margin-top:10px;
        }

        .delete-form{
            margin:0;
        }

        .delete-form .btn{
            width:100%;
        }

        .btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            width:100%;
            min-height:var(--ogys-btn-h);
            padding:0 14px;
            border:none;
            border-radius:10px;
            text-decoration:none;
            font-size:13px;
            font-weight:800;
            line-height:1;
            white-space:nowrap;
            cursor:pointer;
        }

        .btn-primary{
            background:var(--ogys-btn);
            color:#fff;
        }

        .btn-primary:hover{
            background:var(--ogys-btn-hover);
        }

        .btn-danger{
            background:var(--ogys-danger);
            color:#fff;
        }

        .btn-danger:hover{
            background:var(--ogys-danger-hover);
        }

        .btn-block{
            width:100%;
        }

        .notice{
            margin-top:8px;
            padding:8px 10px;
            border-radius:10px;
            font-size:12px;
            line-height:1.4;
            font-weight:700;
        }

        .notice-muted{
            color:var(--ogys-muted);
            background:#f5f5f6;
        }

        .bottom-back-wrap{
            padding-top:4px;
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

        .admin-link-wrap{
            margin-top:10px;
        }

        .admin-link{
            display:flex;
            align-items:center;
            justify-content:center;
            min-height:38px;
            border:1px dashed var(--ogys-admin-line);
            border-radius:10px;
            background:var(--ogys-admin-soft);
            color:var(--ogys-admin-text);
            text-decoration:none;
            font-size:12px;
            font-weight:800;
        }

        .admin-link:hover{
            background:#e6f5ef;
        }

        @media (max-width: 380px){
            .ogys-wrap{
                padding:7px 8px 14px;
            }

            .section-title{
                font-size:14px;
            }

            .my-reservation-main{
                font-size:16px;
            }

            .slot-item{
                font-size:12px;
            }

            .input-number,
            .textarea{
                font-size:13px;
            }

            .btn{
                min-height:34px;
                font-size:12px;
                padding:0 12px;
            }

            .back-link-bottom{
                min-height:34px;
                font-size:12px;
            }
        }

                .remaining-info{
            margin-bottom:8px;
            padding:8px 10px;
            border:1px solid #d9e6dc;
            border-radius:10px;
            background:#f4faf6;
            font-size:12px;
            line-height:1.4;
            color:#496154;
            font-weight:700;
        }

        .remaining-info strong{
            font-size:14px;
            color:#1f5130;
        }
    </style>
</x-ogys-layout>