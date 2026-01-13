<!DOCTYPE html>
<html>
<head>
    <title>Register - GadaiSuper</title>
</head>
<body>
<div class="card">
    <h2>Register</h2>

    <form method="POST" action="/register">
        @csrf
        <input name="name" placeholder="Nama">
        <input name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Password">
        <button>Register</button>
    </form>
</div>
</body>
</html>
