<?php
require 'conexao.php';
session_start();
if(!isset($_SESSION["usuario_id"])) { header("Location: login.php"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    
    $stmt = $conexao->prepare("INSERT INTO tarefas (titulo, descricao, status_) VALUES (?, ?, 'pendente')");
    $stmt->execute([$titulo, $descricao]);
    header("Location: index.php");
    exit;
}
include 'layout.php';
?>
<h2>Nova Tarefa</h2>
<form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
        <label>Título</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Descrição</label>
        <textarea name="descricao" class="form-control" rows="3"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Salvar</button>
    <a href="index.php" class="btn btn-secondary">Voltar</a>
</form>