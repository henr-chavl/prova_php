<?php
include 'conexao.php';
session_start();
if(!isset($_SESSION["usuario_id"])) { header("Location:login.php"); exit; }

$stmt = $conexao->query("SELECT * FROM tarefas ORDER BY id DESC");
$tarefas = $stmt->fetchAll();

include 'layout.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Minhas Tarefas</h2>
    <a href="nova.php" class="btn btn-success">Nova Tarefa</a>
</div>

<table class="table table-hover bg-white shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>Título</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($tarefas as $t): ?>
        <tr>
            <td><?= htmlspecialchars($t['titulo']) ?></td>
            <td>
                <?php if($t['status_'] == 'concluída'): ?>
                    <span class="badge bg-success">Concluída</span>
                <?php else: ?>
                    <span class="badge bg-warning text-dark">Pendente</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="editar.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-info">Editar</a>
                <a href="concluir.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-primary">Concluir</a>
                <a href="excluir.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>