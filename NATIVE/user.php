<?php
session_start();
require 'functions.php';

// Proteksi: harus login dulu
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil data produk
$query = mysqli_query($conn, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk - AEM SHOP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background-color: black;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        
        .topbar {
            background: #111;
            border: 1px solid red;
            padding: 15px 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px;
        }
        
        .welcome {
            color: red;
            font-size: 16px;
        }
        
        .nav-links a {
            color: red;
            text-decoration: none;
            margin-left: 20px;
            padding: 8px 15px;
            border: 1px solid red;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .nav-links a:hover {
            background: red;
            color: black;
        }
        
        h2 {
            text-align: center;
            color: red;
            margin-bottom: 30px;
        }
        
        .produk-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .produk-card {
            background: #111;
            border: 1px solid red;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s;
        }
        
        .produk-card:hover {
            transform: translateY(-5px);
            border-color: #ff4444;
        }
        
        .produk-gambar {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #222;
        }
        
        .produk-info {
            padding: 15px;
        }
        
        .produk-nama {
            font-size: 18px;
            font-weight: bold;
            color: red;
            margin-bottom: 10px;
        }
        
        .produk-harga {
            font-size: 20px;
            color: #ff6666;
            margin-bottom: 8px;
        }
        
        .produk-stok {
            font-size: 12px;
            color: #888;
            margin-bottom: 8px;
        }
        
        .produk-kategori {
            font-size: 12px;
            color: #ff9999;
            margin-bottom: 15px;
        }
        
        .btn-beli {
            display: block;
            background: red;
            color: black;
            text-align: center;
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .btn-beli:hover {
            background: #cc0000;
        }
        
        .empty {
            text-align: center;
            color: red;
            font-size: 18px;
            padding: 50px;
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="welcome">
        👋 Halo, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong> (<?= $_SESSION['role']; ?>)
    </div>
    <div class="nav-links">
        <a href="keranjang.php">🛒 Keranjang</a>
        <a href="logout.php">🚪 Logout</a>
    </div>
</div>

<h2>🛍️ Daftar Produk</h2>

<div class="produk-grid">
    <?php 
    $no = 1;
    while($data = mysqli_fetch_assoc($query)): 
        // Cek apakah gambar ada
        $gambarPath = 'img/' . $data['gambar'];
        if (!file_exists($gambarPath) || empty($data['gambar'])) {
            $gambarPath = 'img/default.jpg'; // pakai gambar default jika tidak ada
        }
    ?>
    <div class="produk-card">
        <img class="produk-gambar" src="<?= $gambarPath ?>" alt="<?= htmlspecialchars($data['NamaProduk']); ?>" 
             onerror="this.src='img/default.jpg'">
        <div class="produk-info">
            <div class="produk-nama"><?= htmlspecialchars($data['NamaProduk']); ?></div>
            <div class="produk-harga">Rp <?= number_format($data['harga'], 0, ',', '.'); ?></div>
            <div class="produk-stok">Stok: <?= $data['stok']; ?></div>
            <div class="produk-kategori">📁 <?= htmlspecialchars($data['kategori']); ?></div>
            <a href="beli.php?id=<?= $data['id_produk']; ?>" class="btn-beli" 
               onclick="return confirm('Tambah ke keranjang?')">🛒 Beli</a>
        </div>
    </div>
    <?php endwhile; ?>
    
    <?php if (mysqli_num_rows($query) == 0): ?>
        <div class="empty">😞 Belum ada produk tersedia</div>
    <?php endif; ?>
</div>

</body>
</html>