<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Logout</title>

    <!-- Redireciona automaticamente -->
    <meta http-equiv="refresh" content="3;url=login.php">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #ffc0cb, #ff69b4);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            border-radius: 20px;
            padding: 30px;
            width: 350px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            color: #ff1493;
        }

        .btn-pink {
            background-color: #ff69b4;
            color: white;
        }

        .btn-pink:hover {
            background-color: #ff1493;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Logout realizado 💖</h2>

    <p>Você saiu do sistema com sucesso.</p>

    <p>Redirecionando para o login...</p>

    <a href="login.php" class="btn btn-pink w-100 mt-3">
        Voltar agora
    </a>
</div>

</body>
</html>