<?php
session_start();
require_once "../config/db.php";

// Só admin pode acessar
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['status'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Buscar produto
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    die("Produto não encontrado!");
}

// Atualizar produto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $estoque = $_POST['estoque'];

    $nomeArquivo = $produto['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $nomeArquivo = uniqid("prod_") . "." . $ext;
        $caminho = "../public/uploads/" . $nomeArquivo;
        move_uploaded_file($_FILES['foto']['tmp_name'], $caminho);
    }

    $stmt = $pdo->prepare("UPDATE produtos SET nome=?, descricao=?, preco=?, foto=?, estoque=? WHERE id=?");
    $stmt->execute([$nome, $descricao, $preco, $nomeArquivo, $estoque, $id]);

    header("Location: produtos.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Produto</title>
</head>
<body>
  <h1>Editar Produto</h1>
  <form method="post" enctype="multipart/form-data">
    <label for="nome">Nome:</label>
    <input type="text" name="nome" id="nome" value="<?= htmlspecialchars($produto['nome']); ?>" required>
    <br>
    <label for="descricao">Descrição:</label>
    <textarea name="descricao" id="descricao" required><?= htmlspecialchars($produto['descricao']); ?></textarea>
    <br>
    <label for="preco">Preço:</label>
    <input type="number" step="0.01" name="preco" id="preco" value="<?= (float)$produto['preco']; ?>" required>
    <br>
    <label for="estoque">Estoque:</label>
    <input type="number" name="estoque" id="estoque" min="0" value="<?= (int)$produto['estoque']; ?>" required>
    <br>
    <label for="foto">Foto:</label>
    <input type="file" name="foto" id="foto">
    <br>
    <?php if (!empty($produto['foto'])): ?>
      <img src="../public/uploads/<?= htmlspecialchars($produto['foto']); ?>" width="100">
    <?php endif; ?>
    <br>
    <button type="submit">Salvar Alterações</button>
  </form>
  <p><a href="produtos.php">Voltar</a></p>
</body>
</html>
