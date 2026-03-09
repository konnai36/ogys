<h1>{{ $org->name }}</h1>

<p>イベント一覧</p>

@if($events->isEmpty())
    <p>イベントはまだ登録されていません。</p>
@else
    <ul>
        @foreach($events as $event)
            <li>
                <a href="{{ route('event.show', [
                    'org' => $org->slug,
                    'event' => $event->slug
                ]) }}">
                    {{ $event->name }}
                </a>
            </li>
        @endforeach
    </ul>
@endif

<hr>
<a href="{{ route('portal.index') }}">← 組織一覧へ戻る</a>
