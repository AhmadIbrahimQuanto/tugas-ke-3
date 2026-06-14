<?php
require 'functions.php';

// ambil id & data
$id = (int)$_GET["id"];
$brg = query("SELECT * FROM barang WHERE id = $id")[0];

// cek submit
if (isset($_POST["submit"])) {
    if(ubah($_POST) > 0 ){
        echo"
        <script>
        alert('Data berhasil diubah');
        document.location.href = 'index.php';
        </script>";
    } else {
        echo"
        <script>
        alert('Data gagal diubah');
        document.location.href = 'index.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ubah Produk</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background-color: #f5f5f5;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 20px;
}

.container {
    width: 100%;
    max-width: 500px;
    margin: 50px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

h1 {
    text-align: center;
    color: #d32f2f;
    margin-bottom: 25px;
}

label {
    font-weight: bold;
}

input {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

button {
    width: 100%;
    padding: 12px;
    background: #d32f2f;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background: #b71c1c;
}
</style>

</head>
<body>

<div class="container">
    <h1>Ubah Produk</h1>

    <!-- 🔥 PENTING -->
    <form action="" method="post" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $brg["id"]; ?>">
        
        <!-- 🔥 SIMPAN FOTO LAMA -->
        <input type="hidden" name="FotoLama" value="<?= $brg["Foto"]; ?>">

        <label>Nama Produk</label>
        <input type="text" name="NamaProduk" required value="<?= $brg["NamaProduk"]; ?>">

        <label>Harga</label>
        <input type="text" name="harga" required value="<?= $brg["harga"]; ?>">

        <label>Stok</label>
        <input type="text" name="stok" required value="<?= $brg["stok"]; ?>">

        <label>Foto (kosongkan jika tidak ingin mengganti)</label>
        <input type="file" name="Foto">

        <!-- 🔥 tampilkan gambar lama -->
        <img src="img/<?= $brg['Foto']; ?>" width="100" style="margin-bottom:15px;">

        <label>Kategori</label>
        <input type="text" name="kategori" required value="<?= $brg["kategori"]; ?>">

        <button type="submit" name="submit">Ubah Data</button>
    </form>
</div>

</body>
</html>