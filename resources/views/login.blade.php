<!DOCTYPE html>
<html>
<head>

    <title>Login</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>

<div class="card">

    <h1>Login Admin</h1>

    <form method="POST" action="/login">

        @csrf

        <input type="text" name="username" placeholder="Username">
        <br><br>

        <input type="password" name="password" placeholder="Password">
        <br><br>

        <button type="submit">
            Login
        </button>

    </form>

</div>

</body>
</html>