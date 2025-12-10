@extends('layouts.app')

@section('content')

<h2>➕ Tambah Produk</h2>

<form method="POST" action="/products/store">
    @csrf

    <label>Nama Produk</label>
    <input type="text" name="name" required>

    <label>Harga</label>
    <input type="number" name="price" required>

    <label>Deskripsi</label>
    <textarea name="description" rows="4"></textarea>

    <br>
    <button class="btn">Simpan Produk</button>
</form>

@endsection
