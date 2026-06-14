<?php
session_start();
require 'functions.php';

if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: index.php");
    } else {
        header("Location: user.php");
    }
    exit;
}

if (isset($_POST["login"])) {
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = $_POST["password"];
    
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row["password"])) {
            $_SESSION["login"] = true;
            $_SESSION["id_user"] = $row["id_user"];
            $_SESSION["username"] = $row["username"];
            $_SESSION["role"] = $row["role"];
            
            // Redirect berdasarkan role
            if ($row["role"] == "admin") {
                echo "<script>
                    alert('Selamat datang Admin, " . $row["username"] . "!');
                    window.location.href = 'index.php';
                </script>";
            } else {
                echo "<script>
                    alert('Selamat datang, " . $row["username"] . "!');
                    window.location.href = 'user.php';
                </script>";
            }
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AEM SHOP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: black;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: #111;
            border: 1px solid red;
            border-radius: 10px;
            padding: 40px;
            width: 350px;
            text-align: center;
        }
        h2 {
            color: red;
            margin-bottom: 25px;
        }
        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .input-group label {
            display: block;
            color: red;
            margin-bottom: 8px;
            font-size: 14px;
        }
        input {
            width: 100%;
            padding: 12px;
            background: black;
            border: 1px solid red;
            color: red;
            border-radius: 5px;
            font-size: 14px;
        }
        input::placeholder {
            color: #ff6666;
        }
        input:focus {
            outline: none;
            border-color: #ff4444;
        }
        button {
            width: 100%;
            padding: 12px;
            background: red;
            color: black;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #cc0000;
        }
        .error {
            background: #330000;
            color: #ff6666;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .register-link {
            margin-top: 20px;
            color: #666;
        }
        .register-link a {
            color: #ff6666;
            text-decoration: none;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        .admin-link {
            margin-top: 10px;
            font-size: 12px;
        }
        .admin-link a {
            color: #555;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔐 LOGIN AEM SHOP</h2>
        
        <?php if (isset($error)): ?>
            <div class="error">⚠️ <?= $error; ?></div>
        <?php endif; ?>
        
        <form method="post">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required autofocus>
            </div>
            
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            
            <button type="submit" name="login">LOGIN</button>
        </form>
        
        <div class="register-link">
            Belum punya akun? <a href="register/index.php">Registrasi di sini</a>
        </div>
        
        <div class="admin-link">
            <a href="register_admin.php">🔑 Registrasi Admin</a>
        </div>
    </div>
</body>
</html>