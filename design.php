<?php
session_start();

if (!isset($_SESSION['funcao']) || $_SESSION['funcao'] !== 'design') {
    echo "Acesso negado";
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Design</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
</head>

<body>

    <div class="card">
        <div class="icon">
            <img src="assets/logo.svg" alt="logo" width="56" height="56">
        </div>
        <h1>Área de Treinos</h1>
        <p class="sub">Bem-vinda, <strong><?php echo $_SESSION['usuario']; ?></strong></p>

        <hr>

        <p>Plano, exercícios e rotinas — tudo aqui para sua academia 💪</p>

        <a href="logout.php" class="btn btn-pink w-100 mt-3">Sair</a>
    </div>

</body>

</html>