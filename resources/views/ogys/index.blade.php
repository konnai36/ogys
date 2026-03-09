<h1>{{ $organization->name }}</h1>

<h2>{{ $event->name }}</h2>

<ul>
@foreach($days as $d)
<li>{{ $d->date }} 定員 {{ $d->capacity }}</li>
@endforeach
</ul>

