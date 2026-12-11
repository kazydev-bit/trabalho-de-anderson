<?php
// DELETE
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM tarefas WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $msg = $stmt->rowCount() ? 'Tarefa excluída com sucesso!' : 'Tarefa não encontrada.';
    header('Location: index.php?ok=' . urlencode($msg));
    exit;
}
header('Location: index.php');
