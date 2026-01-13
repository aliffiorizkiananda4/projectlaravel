<!DOCTYPE html>
<html>
<head>
    <title>Login - GadaiSuper</title>
    <style>
        body { font-family: Arial; background:#f4f6f8; }
        .card {
            width:350px; margin:100px auto;
            padding:30px; background:white;
            border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,.1);
        }
        input, button {
            width:100%; padding:10px; margin-top:10px;
        }
        button { background:#2563eb; color:white; border:none; }
    </style>
</head>
<body>
<div class="card">
    <h2>Login GadaiSuper</h2>

    <form method="POST" action="/login">
        @csrf
        <input type="email" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">
        <button>Login</button>
    </form>

    <p>Belum punya akun? <a href="/register">Register</a></p>
</div>
</body>
</html>
