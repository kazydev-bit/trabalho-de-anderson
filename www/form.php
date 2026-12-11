<?php /* Formulário reutilizado em criar.php e editar.php. Espera $t (array) e $erro */ ?>
<?php if (!empty($erro)): ?><div class="msg erro"><?= h($erro) ?></div><?php endif; ?>
<div class="card">
<form method="post">
  <label>Título *</label>
  <input type="text" name="titulo" maxlength="120" required value="<?= h($t['titulo']) ?>">

  <label>Descrição</label>
  <textarea name="descricao" rows="4"><?= h($t['descricao']) ?></textarea>

  <label>Prioridade</label>
  <select name="prioridade">
    <?php foreach (['baixa','media','alta'] as $p): ?>
      <option value="<?= $p ?>" <?= $t['prioridade']===$p?'selected':'' ?>><?= ucfirst($p) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Status</label>
  <select name="status">
    <?php foreach (['pendente'=>'Pendente','andamento'=>'Em andamento','concluida'=>'Concluída'] as $v=>$r): ?>
      <option value="<?= $v ?>" <?= $t['status']===$v?'selected':'' ?>><?= $r ?></option>
    <?php endforeach; ?>
  </select>

  <label>Prazo</label>
  <input type="date" name="prazo" value="<?= h($t['prazo']) ?>">

  <p><button class="btn verde" type="submit">Salvar</button>
     <a class="btn cinza" href="index.php">Cancelar</a></p>
</form>
</div>
