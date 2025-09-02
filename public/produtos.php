<?php 
require_once("../config/db.php");
include("../includes/header.php"); 
?>
<link rel="stylesheet" href="css/produtos.css">

<?php
$stmt = $pdo->query("SELECT id, nome, descricao, preco, foto, estoque FROM produtos ORDER BY id DESC");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Produtos</h2>
<div class="produtos-grid">
  <?php foreach ($produtos as $p): ?>
    <div class="card">
      <?php if (!empty($p['foto'])): ?>
        <img src="uploads/<?= htmlspecialchars($p['foto']); ?>" 
             alt="<?= htmlspecialchars($p['nome']); ?>" 
             class="card-img-top">
      <?php endif; ?>
      <div class="card-body">
        <h3 class="card-title"><?= htmlspecialchars($p['nome']); ?></h3>
        <p class="card-text"><?= nl2br(htmlspecialchars($p['descricao'])); ?></p>
        <strong>R$ <?= number_format((float)$p['preco'], 2, ',', '.'); ?></strong>
        <p>Estoque: <?= (int)$p['estoque']; ?></p>
        <?php if ($p['estoque'] > 0): ?>
          <form action="adicionar_carrinho.php" method="post" class="form-produto">
            <input type="hidden" name="id" value="<?= (int)$p['id']; ?>">
            <label>
              Qtd:
              <input type="number" name="qtd" min="1" max="<?= (int)$p['estoque']; ?>" value="1" required>
            </label>
            <button type="submit" class="btn btn-primary">Comprar</button>
          </form>
        <?php else: ?>
          <button class="btn btn-secondary" disabled>Esgotado</button>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php include("../includes/footer.php"); ?>
