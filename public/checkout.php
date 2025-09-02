<?php
// Inicia a sessão para acessar o carrinho
session_start();
require_once("../config/db.php");

$usuario_id = $_SESSION['usuario']['id'] ?? null;
if (!$usuario_id) {
    header("Location: login.php");
    exit;
}

// Busca os itens do carrinho do usuário
$stmt = $pdo->prepare("SELECT produto_id, quantidade FROM carrinho WHERE usuario_id = ?");
$stmt->execute([$usuario_id]);
$itens = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($itens as $item) {
    // Atualiza o estoque, garantindo que não fique negativo
    $stmt = $pdo->prepare("UPDATE produtos SET estoque = estoque - :qtd WHERE id = :id AND estoque >= :qtd");
    $stmt->execute([
        'qtd' => $item['quantidade'],
        'id' => $item['produto_id']
    ]);
}

// Limpa o carrinho do usuário após a compra
$stmt = $pdo->prepare("DELETE FROM carrinho WHERE usuario_id = ?");
$stmt->execute([$usuario_id]);

echo "<h2>Compra finalizada com sucesso!</h2>";
echo "<a href='produtos.php'>Voltar para produtos</a>";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Compra Finalizada</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 100px;
        }
        .sucesso {
            padding: 20px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;00
            border-radius: 10px;
            display: inline-block;
        }
        a {
            display: block;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>
    <!-- Mensagem de sucesso -->
    <div class="sucesso">
        <h2>✅ Compra realizada com sucesso!</h2>
        <p>Obrigado por comprar em nossa loja.</p>
    </div>

    <!-- Link para voltar à loja -->
    <a href="index.php">Voltar à loja</a>
</body>
</html>
