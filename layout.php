<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Tarefas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">Gerenciador</a>
            <?php if(isset($_SESSION["usuario_id"])): ?>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><span class="nav-link text-white">Olá, <?= $_SESSION["usuario"] ?></span></li>
                    <li class="nav-item"><a class="nav-link btn btn-danger btn-sm ms-2" href="logout.php">Sair</a></li>
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </nav>
    <div class="container">