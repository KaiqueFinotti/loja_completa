<?php 
require_once("../config/db.php");

$erro = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST['nome'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $senha = $_POST['senha'] ?? "";
    $confirmar = $_POST['confirmar'] ?? "";

    if ($senha !== $confirmar) {
        $erro = "As senhas não coincidem.";
    } else {
        try {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
            $stmt->execute([$nome, $email, $hash]);
            header("Location: login.php?ok=1");
            exit;
        } catch (PDOException $e) {
            $erro = "Erro ao cadastrar: " . ($e->getCode() === '23000' ? "Email já cadastrado." : "tente novamente.");
        }
    }
}

include("../includes/header.php"); 
?>
<h2>Cadastro</h2>
<?php if($erro): ?><p class="erro"><?= htmlspecialchars($erro); ?></p><?php endif; ?>
<form method="post" class="form">
  <input type="text" name="nome" placeholder="Nome" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="senha" placeholder="Senha" required>
  <input type="password" name="confirmar" placeholder="Confirmar senha" required>
  <button type="submit" class="btn">Cadastrar</button>
</form>
<?php include("../includes/footer.php"); ?>
