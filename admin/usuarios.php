<?php
session_start();
require_once "../config/db.php";

// Só admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['status'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

// Atualizar status
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    $stmt = $pdo->prepare("UPDATE usuarios SET status=? WHERE id=?");
    $stmt->execute([$status, $id]);
    header("Location: usuarios.php");
    exit();
}

// Listar usuários
$stmt = $pdo->query("SELECT * FROM usuarios");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Usuários</title>
</head>
<body>
    <h1>Gerenciar Usuários</h1>
    <table border="1">
        <tr><th>ID</th><th>Nome</th><th>Email</th><th>Status</th><th>Ação</th></tr>
        <?php foreach($usuarios as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= $u['nome'] ?></td>
                <td><?= $u['email'] ?></td>
                <td><?= $u['status'] ?></td>
                <td>
                    <a href="usuarios.php?id=<?= $u['id'] ?>&status=admin">Tornar Admin</a> | 
                    <a href="usuarios.php?id=<?= $u['id'] ?>&status=cliente">Tornar Cliente</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <button type="button" onclick="window.location.href='index.php'">Voltar</button>
</body>
</html>
