<?php
session_start();
require_once "../config/db.php";

// Só admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['status'] !== 'admin') {
    header("Location: ../public/login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Buscar foto para apagar do servidor também
$stmt = $pdo->prepare("SELECT foto FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if ($produto) {
    if (!empty($produto['foto'])) {
        $caminho = "../public/uploads/" . $produto['foto'];
        if (file_exists($caminho)) {
            unlink($caminho); // apaga a imagem
        }
    }

    $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: produtos.php");
exit();
