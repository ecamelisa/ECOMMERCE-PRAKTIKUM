<h2>Register</h2>

<form method="POST" action="/register">
    @csrf
    Nama:<br>
    <input type="text" name="name"><br><br>

    Email:<br>
    <input type="email" name="email"><br><br>

    Password:<br>
    <input type="password" name="password"><br><br>

    <button type="submit">Daftar</button>
</form>

<a href="/login">Sudah punya akun?</a>
