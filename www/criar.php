<?php
// INSERT
require 'conexao.php';

$t = ['titulo'=>'','descricao'=>'','prioridade'=>'media','status'=>'pendente','prazo'=>''];
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $t = array_merge($t, array_intersect_key($_POST, $t));
    if (trim($t['titulo']) === '') {
        $erro = 'O título é obrigatório.';
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO tarefas (titulo, descricao, prioridade, status, prazo)
             VALUES (:titulo, :descricao, :prioridade, :status, :prazo)"
        );
        $stmt->execute([
            ':titulo'     => trim($t['titulo']),
            ':descricao'  => $t['descricao'],
            ':prioridade' => $t['prioridade'],
            ':status'     => $t['status'],
            ':prazo'      => $t['prazo'] !== '' ? $t['prazo'] : null,
        ]);
        header('Location: index.php?ok=' . urlencode('Tarefa cadastrada com sucesso!'));
        exit;
    }
}
include 'topo.php';
echo '<h2>Nova tarefa</h2>';
include 'form.php';
include 'rodape.php';
