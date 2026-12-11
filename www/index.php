<?php
// SELECT - lista tarefas, com filtros
require 'conexao.php';

$busca  = trim($_GET['busca']  ?? '');
$status = $_GET['status'] ?? '';

$sql    = "SELECT id, titulo, descricao, prioridade, status, prazo FROM tarefas WHERE 1=1";
$params = [];

if ($busca !== '') {
    $sql .= " AND (titulo LIKE :busca OR descricao LIKE :busca)";
    $params[':busca'] = "%$busca%";
}
if (in_array($status, ['pendente','andamento','concluida'], true)) {
    $sql .= " AND status = :status";
    $params[':status'] = $status;
}
$sql .= " ORDER BY FIELD(status,'andamento','pendente','concluida'), prazo IS NULL, prazo ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tarefas = $stmt->fetchAll();

include 'topo.php';
?>
<?php if (isset($_GET['ok'])): ?><div class="msg"><?= h($_GET['ok']) ?></div><?php endif; ?>

<form class="filtros" method="get">
  <input type="text" name="busca" placeholder="Buscar por título ou descrição" value="<?= h($busca) ?>">
  <select name="status">
    <option value="">Todos os status</option>
    <?php foreach (['pendente'=>'Pendente','andamento'=>'Em andamento','concluida'=>'Concluída'] as $v=>$r): ?>
      <option value="<?= $v ?>" <?= $status===$v?'selected':'' ?>><?= $r ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn" type="submit">Filtrar</button>
  <a class="btn cinza" href="index.php">Limpar</a>
</form>

<table>
  <tr><th>#</th><th>Título</th><th>Prioridade</th><th>Status</th><th>Prazo</th><th>Ações</th></tr>
  <?php if (!$tarefas): ?>
    <tr><td colspan="6" class="vazio">Nenhuma tarefa encontrada.</td></tr>
  <?php endif; ?>
  <?php foreach ($tarefas as $t): ?>
  <tr>
    <td><?= $t['id'] ?></td>
    <td><strong><?= h($t['titulo']) ?></strong><br><small><?= h($t['descricao']) ?></small></td>
    <td><span class="tag <?= h($t['prioridade']) ?>"><?= h($t['prioridade']) ?></span></td>
    <td><span class="tag <?= h($t['status']) ?>"><?= h($t['status']) ?></span></td>
    <td><?= $t['prazo'] ? date('d/m/Y', strtotime($t['prazo'])) : '-' ?></td>
    <td>
      <a class="btn" href="editar.php?id=<?= $t['id'] ?>">Editar</a>
      <?php if ($t['status'] !== 'concluida'): ?>
      <form method="post" action="editar.php?id=<?= $t['id'] ?>">
        <input type="hidden" name="acao" value="concluir">
        <button class="btn verde" type="submit">Concluir</button>
      </form>
      <?php endif; ?>
      <form method="post" action="excluir.php" onsubmit="return confirm('Excluir esta tarefa?')">
        <input type="hidden" name="id" value="<?= $t['id'] ?>">
        <button class="btn vermelho" type="submit">Excluir</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php include 'rodape.php'; ?>
