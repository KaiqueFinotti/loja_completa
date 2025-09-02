<?php
<?php
session_start();
require_once "../config/db.php";

// Só admin pode cadastrar
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['status'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $estoque = $_POST['estoque'];

    $foto = '';
    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto = uniqid("prod_") . "." . $ext;
        $caminho = "../public/uploads/" . $foto;
        move_uploaded_file($_FILES['foto']['tmp_name'], $caminho);
    }

    $stmt = $pdo->prepare("INSERT INTO produtos (nome, descricao, preco, foto, estoque) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nome, $descricao, $preco, $foto, $estoque]);

    header("Location: produtos.php");
    exit();
}
?>
<form method="post" enctype="multipart/form-data">
  <label for="nome">Nome:</label>
  <input type="text" name="nome" id="nome" required>
  <br>
  <label for="descricao">Descrição:</label>
  <textarea name="descricao" id="descricao" required></textarea>
  <br>
  <label for="preco">Preço:</label>
  <input type="number" step="0.01" name="preco" id="preco" required>
  <br>
  <label for="estoque">Estoque:</label>
  <input type="number" name="estoque" id="estoque" min="0" value="0" required>
  <br>
  <label for="foto">Foto:</label>
  <input type="file" name="foto" id="foto">
  <br>
  <button type="submit">Cadastrar Produto</button>
</form>