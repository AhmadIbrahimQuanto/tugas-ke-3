<?php
require 'functions.php';
$data = query("SELECT * FROM barang");
?>

<!DOCTYPE html>
<html>
<head>
    <title>GEi SHOP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: black ;
        }

        h2 {
            text-align: center;
            color: red;
        }

        h1 {
            text-align: center;
        }

        table {
            border-collapse: collapse;
            margin: 20px auto;
            background-color: white;
        }

        th, td {
            padding: 10px 15px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: black ;
            color: red;
        }
        
        td {
           background-color: black;
            color: red; 
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #ddd;
        }
    </style>

</head>
<body>

<h2>OlS SHOP</h2>
<a href="tambah.php">Tambah Produk</a>


<table border="1" cellpadding="8">
<tr>x
    <th>No</th>
    <th>Nama Produk</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Foto</th>
    <th>Kategori</th>
    <th>Aksi</th>
</tr>

<?php $i = 1; ?>
<?php foreach ($data as $row) : ?>
<tr>
    <td><?php echo $i++; ?></td>    
    <td><?php echo $row['NamaProduk']; ?></td>
    <td><?php echo $row['harga']; ?></td>
    <td><?php echo $row['stok']; ?></td>
    <td><img src="img/<?php echo $row['Foto']; ?>" width="100"></td>
    <td><?php echo $row['kategori']; ?></td>
    <td>
        <a href="ubah.php?id=<?= $row["id"]; ?>">ubah</a> |
        <a href="hapus.php?id=<?= $row["id"]; ?>" onclick="return confirm('yakin');">hapus</a>
    </td>
</tr>


<?php endforeach; ?>

</table>

</body>
</html>     