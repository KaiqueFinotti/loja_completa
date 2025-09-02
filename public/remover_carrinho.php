<?php
session_start();
require_once("../config/db.php");

$usuario_id = $_SESSION['usuario']['id'] ?? null;
$id = $_GET['id'] ?? null;

if ($usuario_id && $id) {
    $stmt = $pdo->prepare("DELETE FROM carrinho WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id, $usuario_id]);
}

header("Location: carrinho.php");
exit;
