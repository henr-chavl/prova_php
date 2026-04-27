<?php
require 'conexao.php';
session_start();
if(isset($_GET['id'])){
    $stmt = $conexao->prepare("UPDATE tarefas SET status_ = 'concluída' WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}
header("Location: index.php");