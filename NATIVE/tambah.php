<?php
require 'functions.php';
//koneksi

if (isset($_POST["submit"])){
    if(tambah($_POST) > 0 ){
    echo"
    <script>
    alert('Data berhasil DItambahkan');
    document.location.href = 'index.php';
    </script>";
    }else {
    echo"
    <script>
    alert('Data gagal DItambahkan');
    document.location.href = 'index.php';
    </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Toko</title>
<style>
 {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background-color: #f5f5f5;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
    line-height: 1.6;
    padding: 20px;
}

/* Container utama */
.container {
    width: 100%;
    max-width: 500px;
    margin: 50px auto;
    background-color: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

/* Judul */
h1 {
    text-align: center;
    color: #d32f2f;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

/* Form grup */
.form-group {
    margin-bottom: 20px;
}

/* Label */
label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #444;
}

/* Input field */
input[type="text"],
input[type="number"] {
    width: 90%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
    transition: border-color 0.3s;
}

input[type="text"]:focus,
input[type="number"]:focus {
    outline: none;
    border-color: #d32f2f;
    box-shadow: 0 0 0 2px rgba(211, 47, 47, 0.1);
}

/* Tombol submit */
button[type="submit"] {
    width: 90%;
    padding: 14px;
    background-color: #d32f2f;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 100;
    cursor: pointer;
    transition: background-color 0.3s;
    margin-top: 10px;
}

button[type="submit"]:hover {
    background-color: #b71c1c;
}

/* Link back */
.back {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #666;
    text-decoration: none;
    font-size: 15px;
    padding: 10px;
    transition: color 0.3s;
}

.back:hover {
    color: #d32f2f;
}

/* Responsif untuk mobile */
@media (max-width: 600px) {
    .container {
        margin: 20px auto;
        padding: 20px;
        width: 95%;
    }
    
    body {
        padding: 10px;
    }
}
    </style>
</head>
<body>
    <h1>Tambah Produk</h1>

<a href="index.php">Get back</a>

 <form action="" method="post" enctype="multipart/form-data">
    <ul>
        <li>
            <label>Nama Produk</label>
            <input type="text" name="NamaProduk" required>
        </li>
        <li>
            <label>Harga</label>
            <input type="text" name="harga" required>
        </li>
        <li>
            <label>Stok</label>
            <input type="text" name="stok" required>
        </li>
        <li>
            <label>Foto</label>
            <input type="file" name="Foto" required>
        </li>
        <li>
            <label>Kategori</label>
            <input type="text" name="kategori" required>
        </li>
        <li>
            <button type="submit" name="submit">Tambah Data</button>
        </li>
    </ul>
</form>

</body>
</html>