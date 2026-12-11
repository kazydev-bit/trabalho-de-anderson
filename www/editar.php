<?php
// SELECT (carrega registro) + UPDATE
require 'conexao.php';

$id = (int)($_GET['id'] ?? 0);

// Atalho "Concluir" da listagem (UPDATE apenas do status)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'concluir') {
    $stmt = $pdo->prepare("UPDATE tarefas SET status = 'concluida' WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: index.php?ok=' . urlencode('Tarefa concluída!'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = :id");
$stmt->execute([':id' => $id]);
$t = $stmt->fetch();

if (!$t) {
    header('Location: index.php?ok=' . urlencode('Tarefa não encontrada.'));
    exit;
}
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $t = array_merge($t, array_intersect_key($_POST, $t));
    if (trim($t['titulo']) === '') {
        $erro = 'O título é obrigatório.';
    } else {
        $stmt = $pdo->prepare(
            "UPDATE tarefas
                SET titulo = :titulo, descricao = :descricao, prioridade = :prioridade,
                    status = :status, prazo = :prazo
              WHERE id = :id"
        );
        $stmt->execute([
            ':titulo'     => trim($t['titulo']),
            ':descricao'  => $t['descricao'],
            ':prioridade' => $t['prioridade'],
            ':status'     => $t['status'],
            ':prazo'      => $t['prazo'] !== '' ? $t['prazo'] : null,
            ':id'         => $id,
        ]);
        header('Location: index.php?ok=' . urlencode('Tarefa atualizada com sucesso!'));
        exit;
    }
}
include 'topo.php';
echo '<h2>Editar tarefa #' . $id . '</h2>';
include 'form.php';
include 'rodape.php';
