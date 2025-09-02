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

    // Aqui entra o trecho:
    $stmt = $pdo->prepare("INSERT INTO produtos (nome, descricao, preco, foto, estoque) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nome, $descricao, $preco, $foto, $estoque]);

    header("Location: produtos.php");
    exit();
}

// Listar produtos
$stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
$produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Produtos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { margin-bottom: 20px; }
        input, button { margin: 5px; padding: 8px; }
        ul { list-style: none; padding: 0; }
        li { margin: 10px 0; }
        img { max-width: 100px; display: block; margin-top: 5px; }
    </style>
</head>
<body>
    <h1>Gerenciar Produtos</h1>
    
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="text" name="descricao" placeholder="Descrição" required>
        <input type="number" step="0.01" name="preco" placeholder="Preço" required>
        <input type="number" name="estoque" placeholder="Estoque" min="0" value="0" required>
        <input type="file" name="foto" accept="image/*" required>
        <button type="submit">Cadastrar</button>
        <button type="button" onclick="window.location.href='index.php'">Voltar</button>
    </form>

    <h2>Produtos cadastrados</h2>
    <ul>
        <?php foreach($produtos as $p): ?>
            <li>
                <strong><?= htmlspecialchars($p['nome']) ?></strong> - 
                R$ <?= number_format($p['preco'],2,',','.') ?><br>
                <?php if (!empty($p['foto'])): ?>
                    <img src="../public/uploads/<?= htmlspecialchars($p['foto']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
                <?php endif; ?>
                <a href="editar_produto.php?id=<?= $p['id'] ?>">Editar</a> |
                <a href="excluir_produto.php?id=<?= $p['id'] ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
