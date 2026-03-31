<?php
session_start();

// tempo de bloqueio (24h)
$tempoBloqueio = 86400;

// inicializa
if (!isset($_SESSION['tentativas'])) {
    $_SESSION['tentativas'] = 0;
}

if (!isset($_SESSION['bloqueado_ate'])) {
    $_SESSION['bloqueado_ate'] = 0;
}

// verifica bloqueio
$agora = time();
$tempoRestante = ($_SESSION['bloqueado_ate'] > $agora)
    ? $_SESSION['bloqueado_ate'] - $agora
    : 0;
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>

<body>

    <div class="card">
        <div class="icon">
            <img src="assets/logo.svg" alt="logo" width="56" height="56">
        </div>
        <h2>Login - Academia</h2>

        <form method="POST">
            <div class="mb-3">
                <label>Usuário</label>
                <input type="text" name="usuario" class="form-control">
            </div>

            <div class="mb-3">
                <label>Senha</label>
                <input type="password" name="senha" class="form-control">
            </div>

            <button type="submit" class="btn btn-pink w-100">Entrar</button>
        </form>

        <?php

        $usuarios = [
            "rafaela" => ["senha" => "123", "funcao" => "user"],
            "schuster" => ["senha" => "123", "funcao" => "admin"],
            "Milena" => ["senha" => "123", "funcao" => "design"]
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // 🔴 SE ESTIVER BLOQUEADO
            if ($tempoRestante > 0) {

                $dataBloqueio = date('d/m/Y H:i', $_SESSION['bloqueado_ate']);

                echo "<p class='text-danger text-center mt-3'>🚫 Sistema bloqueado</p>";
                echo "<p class='text-center'>Bloqueado até:<br><strong>$dataBloqueio</strong></p>";
                echo "<p class='text-center'>Acione o administrador 🔒</p>";

            } else {

                $usuario = $_POST['usuario'] ?? '';
                $senha = $_POST['senha'] ?? '';

                // ✅ LOGIN CORRETO
                if (isset($usuarios[$usuario]) && $usuarios[$usuario]['senha'] === $senha) {

                    $_SESSION['tentativas'] = 0; // 🔁 RESET
        
                    $_SESSION['usuario'] = $usuario;
                    $_SESSION['funcao'] = $usuarios[$usuario]['funcao'];

                    if ($_SESSION['funcao'] === 'admin')
                        header("Location: admin.php");
                    if ($_SESSION['funcao'] === 'user')
                        header("Location: user.php");
                    if ($_SESSION['funcao'] === 'design')
                        header("Location: design.php");

                    exit();

                } else {

                    // ❌ LOGIN FALHOU → INCREMENTA
                    $_SESSION['tentativas']++;

                    echo "<p class='text-danger text-center mt-3'>Login inválido ❌</p>";
                    echo "<p class='text-center'>Tentativas: {$_SESSION['tentativas']}/3</p>";

                    // 🔒 BLOQUEIO APÓS 3
                    if ($_SESSION['tentativas'] >= 3) {

                        $_SESSION['bloqueado_ate'] = time() + $tempoBloqueio;
                        $_SESSION['tentativas'] = 0;

                        echo "<p class='text-danger text-center'>Sistema bloqueado por 24h ⏱️</p>";
                    }
                }
            }
        }
        ?>

    </div>

</body>

</html>