<?php
include "service/database.php";
session_start();

$register_message = "";
$success = false;

// Jika sudah login
if(isset($_SESSION["is_login"])) {
    header("location: dhasbord.php");
    exit;
}

// Proses register
if(isset($_POST["register"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if($username == "" || $password == "") {
        $register_message = "❌ Username dan password wajib diisi!";
    } else {

        $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

        if($db->query($sql)) {
            $register_message = "✅ Daftar berhasil, silakan login!";
            $success = true;

            header("refresh:3;url=login.php");
        } else {
            $register_message = "❌ Gagal daftar, username mungkin sudah digunakan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #3d3664, #fad0c4);
    overflow: hidden;
}

/* Bubble animasi */
.bubble {
    position: absolute;
    bottom: -100px;
    width: 40px;
    height: 40px;
    background: rgba(255,255,255,0.3);
    border-radius: 50%;
    animation: rise 10s infinite ease-in;
}

.bubble:nth-child(1){ left:10%; animation-duration:8s;}
.bubble:nth-child(2){ left:30%; animation-duration:12s;}
.bubble:nth-child(3){ left:50%; animation-duration:10s;}
.bubble:nth-child(4){ left:70%; animation-duration:14s;}
.bubble:nth-child(5){ left:90%; animation-duration:9s;}

@keyframes rise {
    0% { transform: translateY(0); opacity: 0; }
    50% { opacity: 1; }
    100% { transform: translateY(-800px); opacity: 0; }
}

/* Card */
.register-card {
    position: relative;
    background: white;
    padding: 40px;
    border-radius: 20px;
    width: 350px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
    animation: fadeIn 1s ease-in-out;
    z-index: 1;
}

.register-card h3 {
    text-align: center;
    font-weight: 700;
    margin-bottom: 20px;
}

/* Input */
.form-control {
    border-radius: 30px;
    padding: 10px 15px;
}

/* Button */
.btn-register {
    border-radius: 30px;
    width: 100%;
    margin-top: 15px;
}

/* Message */
.msg {
    text-align: center;
    font-size: 14px;
    margin-bottom: 10px;
}

/* Animasi */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>

<body>

<!-- Bubble Animation -->
<div class="bubble"></div>
<div class="bubble"></div>
<div class="bubble"></div>
<div class="bubble"></div>
<div class="bubble"></div>

<div class="register-card">
    <h3> Daftar Akun</h3>

    <?php if($register_message != ""): ?>
        <div class="msg">
            <?= $register_message ?>

            <?php if($success): ?>
                <div class="mt-3">
                    <a href="login.php" class="btn btn-primary btn-sm">
                         Login Sekarang
                    </a>
                </div>
                <small>Akan diarahkan otomatis dalam 3,2,1...</small>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <input type="text" class="form-control mb-3" placeholder="Username" name="username" required>
        <input type="password" class="form-control mb-3" placeholder="Password" name="password" required>

        <button type="submit" name="register" class="btn btn-success btn-register">
            Daftar Sekarang
        </button>
    </form>

    <!-- Tombol Login -->
    <div class="text-center mt-3">
        <a href="login.php" class="btn btn-outline-dark w-100" style="border-radius:30px;">
            Login Sekarang
        </a>
    </div>

</div>

</body>
</html>