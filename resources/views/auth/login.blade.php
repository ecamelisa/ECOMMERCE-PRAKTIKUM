@extends('layouts.app')

@section('content')
<div class="card" style="padding:20px; max-width:350px; margin:auto;">
    <h3 class="text-center">Login</h3>

    @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button class="btn w-100">Login</button>
    </form>

    <p class="text-center">Belum punya akun? <a href="/register">Daftar</a></p>
</div>
@endsection
