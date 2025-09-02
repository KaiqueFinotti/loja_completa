<?php
session_start();
require_once("../config/db.php");

$usuario_id = $_SESSION['usuario']['id'] ?? null;
$produto_id = $_POST['id'] ?? null;
$quantidade = $_POST['qtd'] ?? 1;

if (!$usuario_id || !$produto_id) {
    header("Location: produtos.php?erro=1");
    exit;
}

// Verifica estoque disponível
$stmt = $pdo->prepare("SELECT estoque FROM produtos WHERE id = ?");
$stmt->execute([$produto_id]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$produto || $produto['estoque'] < $quantidade) {
    header("Location: produtos.php?erro=estoque");
    exit;
}

// Verifica se já existe esse produto no carrinho do usuário
$stmt = $pdo->prepare("SELECT id, quantidade FROM carrinho WHERE usuario_id = ? AND produto_id = ?");
$stmt->execute([$usuario_id, $produto_id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if ($item) {
    $nova_qtd = $item['quantidade'] + $quantidade;
    if ($nova_qtd > $produto['estoque']) {
        $nova_qtd = $produto['estoque'];
    }
    $stmt = $pdo->prepare("UPDATE carrinho SET quantidade = ? WHERE id = ?");
    $stmt->execute([$nova_qtd, $item['id']]);
} else {
    $stmt = $pdo->prepare("INSERT INTO carrinho (usuario_id, produto_id, quantidade) VALUES (?, ?, ?)");
    $stmt->execute([$usuario_id, $produto_id, $quantidade]);
}

header("Location: carrinho.php");
exit;
