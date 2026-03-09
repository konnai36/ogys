<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $org->name }}</title>
</head>
<body>

<h1>{{ $org->name }}</h1>

<p>イベント一覧</p>

@if(($events ?? collect())->isEmpty())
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

<p>
    <a href="{{ route('portal.index') }}">← 組織一覧へ戻る</a>
</p>

</body>
</html>
