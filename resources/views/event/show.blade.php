<h1>{{ $org->name }} / {{ $event->name }}</h1>

@if ($days->isEmpty())
  <p>開催日がまだ登録されていません。</p>
@else
  <h2>開催日</h2>
  <ul>
    @foreach ($days as $d)
      <li>
        <a href="{{ route('eventday.show', ['org'=>$org->slug, 'event'=>$event->slug, 'date'=>$d->date]) }}">
          {{ $d->date }}
        </a>
      </li>
    @endforeach
  </ul>
@endif
