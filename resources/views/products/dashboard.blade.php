@extends('layouts.app')

@section('content')

<h2>📚 Daftar Produk</h2>

@if(session('success'))
    <div class="alert" style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

<a class="btn" href="/products/create" style="margin-bottom: 20px; display:inline-block;">➕ Tambah Produk Baru</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <!-- Format harga agar tampil dengan titik (Rp 20.000) -->
            <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
            <td>{{ $p->description }}</td>
            <td>
                <a class="btn-edit btn" href="/products/edit/{{ $p->id }}">Edit</a>
                <a class="btn-delete btn" href="/products/delete/{{ $p->id }}" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align: center; padding: 20px;">
                <em>Belum ada produk. Silakan tambah produk baru.</em>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection