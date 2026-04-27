<?php
require 'conexao.php';
session_start();
if(!isset($_SESSION["usuario_id"])) { header("Location: login.php"); exit; }

$id = $_GET['id'];
$stmt = $conexao->prepare("SELECT * FROM tarefas WHERE id = ?");
$stmt->execute([$id]);
$tarefa = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conexao->prepare("UPDATE tarefas SET titulo = ?, descricao = ?, status_ = ? WHERE id = ?");
    $stmt->execute([$_POST['titulo'], $_POST['descricao'], $_POST['status'], $id]);
    header("Location: index.php");
    exit;
}
include 'layout.php';
?>
<h2>Editar Tarefa</h2>
<form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
        <label>Título</label>
        <input type="text" name="titulo" class="form-control" value="<?= $tarefa['titulo'] ?>" required>
    </div>
    <div class="mb-3">
        <label>Descrição</label>
        <textarea name="descricao" class="form-control"><?= $tarefa['descricao'] ?></textarea>
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="pendente" <?= $tarefa['status_'] == 'pendente' ? 'selected' : '' ?>>Pendente</option>
            <option value="concluída" <?= $tarefa['status_'] == 'concluída' ? 'selected' : '' ?>>Concluída</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Atualizar</button>
</form>