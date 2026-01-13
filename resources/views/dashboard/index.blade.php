<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - GadaiSuper</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">GadaiSuper</span>

        <form action="/logout" method="POST">
            @csrf
            <button class="btn btn-light btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-5">
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong></p>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Pengajuan Gadai</h5>
                    <p>Kelola pengajuan gadai</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Data Layanan</h5>
                    <p>Kelola layanan gadai</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <h5>Pembayaran</h5>
                    <p>Kelola pembayaran</p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
