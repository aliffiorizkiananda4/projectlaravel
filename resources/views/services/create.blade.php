<h1>Tambah Service</h1>

<form method="POST" action="{{ route('services.store') }}">
    @csrf
    <input type="text" name="name" placeholder="Nama Service">
    <button type="submit">Simpan</button>
</form>
