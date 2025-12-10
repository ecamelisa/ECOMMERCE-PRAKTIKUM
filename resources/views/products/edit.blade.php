@extends('layouts.app')

@section('content')

<h2>✏️ Edit Produk</h2>

<form method="POST" action="/products/update/{{ $product->id }}">
    @csrf

    <label>Nama Produk</label>
    <input type="text" name="name" value="{{ $product->name }}" required>

    <label>Harga</label>
    <input type="number" name="price" value="{{ $product->price }}" required>

    <label>Deskripsi</label>
    <textarea name="description" rows="4">{{ $product->description }}</textarea>

    <button class="btn">Update Produk</button>
</form>

@endsection
