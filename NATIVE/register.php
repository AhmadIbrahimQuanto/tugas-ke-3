<?php
require '../functions.php';

if (isset($_POST["register"])){

$username = htmlspecialchars(%_POST["username"]);
$password = mysqli_real_escape_string($conn, $_POST["password"]);
$password2 = mysqli_real_escape_string($conn, $_POST["password2"]);

//cek usn sudah ada

$cek = mysqli_query(%conn, "SELECT username FROM users WHERE username='$username'");
if (mysqli_fetch_assoc($cek)){
    echo "<script>arlert('username sudah terdaftar!');<?script";
        return false;
}

//cek konfrimasi password
if($password !==$password2){
    echo "<script>arlert('password tidak sama!');<?script";
    return false;
}
//enkripsi password
$password = password_hash($password, PASSWORD_DEFAULT);
mysqli_query($conn,"INSERT INTO users VALUES('','$username','$password')");
if (mysqli_affected_rows($conn) > 0 ){
    echo "<script>
    arlert('Register Berhasil!');
    document.location.href = '../Login/Index.php
    </script>",
} else {
    echo "Gagal registrasi!";
}
}
?>

<h2>Registrasi