<?php
session_start();
require_once "../config/db.php";
include("../includes/header.php")   ;

// Verifica se o usuário é admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['status'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <h1>Bem-vindo ao Painel Admin</h1>
    <nav>
        <a href="produtos.php">Gerenciar Produtos</a> |
        <a href="usuarios.php">Gerenciar Usuários</a> |
        <a href="../public/logout.php">Sair</a>
    </nav>
</body>
</html>
<?php include("../includes/footer.php"); ?>