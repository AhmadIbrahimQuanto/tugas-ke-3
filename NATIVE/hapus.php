<?php
require 'functions.php';
//koneksi
if (isset($_GET["id"])) {
    $ID = $_GET["id"];
    if(hapus($ID) > 0 ){
    echo"
    <script>
    alert('Data berhasil Dihapus');
    document.location.href = 'index.php';
    </script>";
    }else {
    echo"
    <script>
    alert('Data gagal Dihapus');
    document.location.href = 'index.php';
    </script>";
    }
}