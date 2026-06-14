<?php
$conn = mysqli_connect("localhost", "root", "", "olshop");

if (!$conn) {
    die("Koneksi gagal");
}

// ================== QUERY ==================
function query($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// ================== TAMBAH ==================
function tambah($data){
    global $conn;

    $NamaProduk = htmlspecialchars($data["NamaProduk"]);    
    $harga = htmlspecialchars($data["harga"]);
    $stok = htmlspecialchars($data["stok"]);
    $kategori = htmlspecialchars($data["kategori"]);

    // upload gambar
    $Foto = upload();
    if (!$Foto) {
        return false;
    }

    // query insert (lebih aman pakai nama kolom)
    $query = "INSERT INTO barang 
                (NamaProduk, harga, stok, kategori, Foto) 
              VALUES 
                ('$NamaProduk','$harga','$stok','$kategori','$Foto')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// ================== HAPUS ==================
function hapus($id) {
    global $conn;
    $id  = (int) $id;

    mysqli_query($conn, "DELETE FROM barang WHERE id = $id");

    return mysqli_affected_rows($conn);
}

// ================== UBAH ==================
function ubah($data){
    global $conn;

    $id = (int)$data["id"];
    $NamaProduk = htmlspecialchars($data["NamaProduk"]);
    $harga = htmlspecialchars($data["harga"]);
    $stok = htmlspecialchars($data["stok"]);
    $kategori = htmlspecialchars($data["kategori"]);

    // cek apakah user upload gambar baru
    if ($_FILES['Foto']['error'] === 4) {
        $Foto = $data["FotoLama"];
    } else {
        $Foto = upload();
    }

    $query = "UPDATE barang SET 
                NamaProduk = '$NamaProduk',
                harga = '$harga',
                stok = '$stok',
                kategori = '$kategori',
                Foto = '$Foto'
              WHERE id = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// ================== UPLOAD ==================
function upload() {
    $namaFile = $_FILES['Foto']['name'];  
    $tmpName  = $_FILES['Foto']['tmp_name'];
    $error    = $_FILES['Foto']['error'];

    // tidak ada file diupload
    if ($error === 4){
        return false;
    }

    // ambil ekstensi file
    $ekstensiValid = ['jpg','jpeg','png'];
    $ekstensiFile = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    // cek ekstensi
    if (!in_array($ekstensiFile, $ekstensiValid)) {
        echo "<script>alert('File harus berupa gambar (jpg, jpeg, png)!');</script>";
        return false;
    }

    // buat nama file baru
    $namaFileBaru = uniqid() . '-' . $namaFile;

    // pindahkan file
    move_uploaded_file($tmpName, "img/" . $namaFileBaru);

    return $namaFileBaru;
}   