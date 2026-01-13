<h1>Services</h1>
<a href="{{ route('services.create') }}">Tambah</a>

<ul>
@foreach($services as $service)
    <li>{{ $service->name }}</li>
@endforeach
</ul>
