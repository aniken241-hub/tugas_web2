<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Page</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .welcome-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        .welcome-card h1 {
            font-weight: 700;
            margin-bottom: 15px;
        }

        .welcome-card p {
            color: #555;
            font-size: 18px;
        }

        .btn-custom {
            margin-top: 20px;
            border-radius: 30px;
            padding: 10px 25px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<?php include "layout/header.html" ?>

<main>
    <div class="welcome-card">
        <h1>🎉 Selamat Datang</h1>
        <p>Selamat bergabung di website kami.<br>
        Semoga suka dengan web saya, Terimakasih.</p>

        <a href="login.php" class="btn btn-primary btn-custom">Login</a>
        <a href="register.php" class="btn btn-outline-primary btn-custom">Daftar</a>
    </div>
</main>

<?php include "layout/footer.html" ?>

</body>
</html>