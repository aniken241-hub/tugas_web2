<?php
include "service/database.php";
session_start();

$login_message = "";

// Jika sudah login
if(isset($_SESSION["is_login"])) {
    header("location: dhasbord.php");
    exit;
}

// Proses login
if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $db->query($sql);

    if($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $_SESSION["username"] = $data["username"];
        $_SESSION["is_login"] = true;

        header("location: dhasbord.php");
        exit;
    } else {
        $login_message = "Akun tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #030e3f, #e6d1fc);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

/* Background animasi */
body::before {
    content: '';
    position: absolute;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 10%, transparent 10%);
    background-size: 50px 50px;
    animation: moveBg 10s linear infinite;
}

@keyframes moveBg {
    from { transform: translate(0,0); }
    to { transform: translate(-50px,-50px); }
}

/* Card */
.login-card {
    position: relative;
    background: white;
    padding: 40px;
    border-radius: 20px;
    width: 350px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
    animation: fadeIn 1s ease-in-out;
    z-index: 1;
}

.login-card h3 {
    text-align: center;
    font-weight: 700;
    margin-bottom: 20px;
}

/* Input */
.form-control {
    border-radius: 30px;
    padding: 10px 15px;
}

/* Tombol login */
.btn-login {
    border-radius: 30px;
    padding: 10px;
    width: 100%;
    margin-top: 15px;
}

/* 🔥 Tombol gradient daftar */
.btn-gradient {
    border-radius: 30px;
    background: linear-gradient(45deg, #00c6ff, #0072ff);
    color: white;
    padding: 10px;
    font-weight: bold;
    transition: 0.3s;
    border: none;
}

.btn-gradient:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 20px rgba(211, 45, 45, 0.3);
    color: white;
}

/* Error */
.error-msg {
    color: red;
    text-align: center;
    font-size: 14px;
}

/* Animasi */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>

<body>

<div class="login-card">
    <h3>Login</h3>

    <?php if($login_message != ""): ?>
        <p class="error-msg"><?= $login_message ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <input type="text" class="form-control mb-3" placeholder="Username" name="username" required>
        <input type="password" class="form-control mb-3" placeholder="Password" name="password" required>

        <button type="submit" name="login" class="btn btn-primary btn-login">
            Masuk
        </button>
    </form>

    <!-- 🔥 Tombol Daftar Keren -->
    <div class="text-center mt-3">
        <a href="register.php" class="btn btn-gradient w-100">
            !Daftar Akun Sekarang!
        </a>
    </div>

</div>

</body>
</html>