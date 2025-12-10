<?php
// Contoh data produk (jika belum pakai database)
$produk = [
    ["id" => "PRD001", "nama" => "Beras Premium 5kg", "harga" => 69000, "deskripsi" => "Beras putih kualitas premium, pulen dan wangi."],
    ["id" => "PRD002", "nama" => "Minyak Goreng 1L", "harga" => 15500, "deskripsi" => "Minyak goreng kemasan 1 liter, bening dan sehat."],
    ["id" => "PRD003", "nama" => "Gula Pasir 1kg", "harga" => 14500, "deskripsi" => "Gula pasir kristal putih berkualitas tinggi."],
    ["id" => "PRD004", "nama" => "Tepung Terigu 1kg", "harga" => 14000, "deskripsi" => "Tepung terigu serbaguna untuk kue & gorengan."],
    ["id" => "PRD005", "nama" => "Telur Ayam 1kg", "harga" => 28000, "deskripsi" => "Telur ayam segar ukuran sedang."],
    ["id" => "PRD006", "nama" => "Mie Instan Ayam Bawang", "harga" => 3500, "deskripsi" => "Mie instan rasa ayam bawang favorit semua orang."]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<header>
    <div class="logo">ABADIGACUNG</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="logout.php" class="logout">Logout</a>
    </nav>
</header>

<!-- CONTAINER -->
<div class="container">
    <h1>Daftar Produk Sembako</h1>

    <a href="tambah_produk.php" class="btn-tambah">+ Tambah Produk</a>

    <table>
        <thead>
            <tr>
                <th>ID Produk</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produk as $p) : ?>
            <tr>
                <td><?= $p["id"]; ?></td>
                <td><?= $p["nama"]; ?></td>
                <td>Rp <?= number_format($p["harga"], 0, ',', '.'); ?></td>
                <td><?= $p["deskripsi"]; ?></td>
                <td>
                    <a href="edit.php?id=<?= $p['id']; ?>" class="btn-edit">Edit</a>
                    <a href="hapus.php?id=<?= $p['id']; ?>" class="btn-hapus" 
                       onclick="return confirm('Yakin ingin hapus produk ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- FOOTER -->
<footer>
    <p>&copy; <?= date('Y'); ?> ABADIGACUNG — Manajemen Produk Sistem Sembako</p>
</footer>

</body>
</html>
