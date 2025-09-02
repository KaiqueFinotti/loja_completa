<?php 
session_start();
require_once("../config/db.php");
include("../includes/header.php"); 

$usuario_id = $_SESSION['usuario']['id'] ?? null;
if (!$usuario_id) {
    echo "<p>Faça login para ver seu carrinho.</p>";
    include("../includes/footer.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT c.id, p.nome, p.foto, c.quantidade, p.preco, (c.quantidade * p.preco) AS subtotal
    FROM carrinho c
    JOIN produtos p ON p.id = c.produto_id
    WHERE c.usuario_id = ?
");
$stmt->execute([$usuario_id]);
$carrinho = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0.0;
foreach ($carrinho as $item) {
    $total += (float)$item['preco'] * (int)$item['quantidade'];
}
?>
<h2>Carrinho</h2>
<?php if(empty($carrinho)): ?>
  <p>Seu carrinho está vazio. <a href="produtos.php">Ver produtos</a></p>
<?php else: ?>
  <table class="tabela">
    <thead>
      <tr>
        <th>Imagem</th>
        <th>Produto</th>
        <th>Qtd</th>
        <th>Preço</th>
        <th>Subtotal</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($carrinho as $item): ?>
        <tr>
          <td>
            <?php if (!empty($item['foto'])): ?>
              <img src="uploads/<?= htmlspecialchars($item['foto']); ?>" alt="<?= htmlspecialchars($item['nome']); ?>" style="width:60px; height:60px; object-fit:contain; border-radius:6px;">
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($item['nome']); ?></td>
          <td><?= (int)$item['quantidade']; ?></td>
          <td>R$ <?= number_format((float)$item['preco'], 2, ',', '.'); ?></td>
          <td>R$ <?= number_format((float)$item['subtotal'], 2, ',', '.'); ?></td>
          <td>
            <a class="btn danger" href="remover_carrinho.php?id=<?= (int)$item['id']; ?>">Remover</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="total"><strong>Total: R$ <?= number_format($total, 2, ',', '.'); ?></strong></p>
  <p><a href="checkout.php">✅ Finalizar Compra</a></p>
<?php endif; ?>
<?php include("../includes/footer.php"); ?>
