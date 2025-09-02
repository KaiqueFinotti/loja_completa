<?php 
require_once("../config/db.php");

$erro = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? "");
    $senha = $_POST['senha'] ?? "";

    $stmt = $pdo->prepare("SELECT id, nome, email, senha, status FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $_SESSION['usuario'] = [
            'id' => $usuario['id'],
            'nome' => $usuario['nome'],
            'email' => $usuario['email'],
            'status' => $usuario['status']
        ];
        header("Location: index.php");
        exit;
    } else {
        $erro = "Email ou senha inválidos!";
    }
}

include("../includes/header.php");
?>
<div class="formsbody">
<h2>Login</h2>
<?php if(isset($_GET['ok'])): ?><p class="ok">Cadastro realizado! Faça login.</p><?php endif; ?>
<?php if($erro): ?><p class="erro"><?= htmlspecialchars($erro); ?></p><?php endif; ?>
<form method="post" class="form">
  <input type="email" name="email" placeholder="Email" required autocomplete="off">
  <input type="password" name="senha" placeholder="Senha" required autocomplete="off">
  <button type="submit" class="btn">Entrar</button>
</form>
</div>
<?php include("../includes/footer.php"); ?>
