<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Minha Loja</title>
  <link rel="icon" href="../assets/img/icone.png" type="image/png">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container">
    <h1 class="logo">🛒 CellTech</h1>
    <nav class="menu">
      <?php if(isset($_SESSION['usuario'])): ?>
        <a href="../public/index.php">Home</a>
        <a href="../public/produtos.php">Produtos</a>
        <a href="../public/carrinho.php">Carrinho</a>
        <span class="saudacao">Olá, <?= htmlspecialchars($_SESSION['usuario']['nome']); ?>!</span>
        <a href="../public/logout.php">Sair</a>
        <?php if($_SESSION['usuario']['status'] == 'admin'): ?>
          <a href="../admin/index.php">Admin</a>
        <?php endif; ?>
      <?php else: ?>
        <a href="../public/login.php">Login</a>
        <a href="../public/cadastro.php">Cadastro</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
