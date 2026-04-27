<?php
require 'conexao.php';
session_start();
if(isset($_GET['id'])){
    $stmt = $conexao->prepare("DELETE FROM tarefas WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}
header("Location: index.php");