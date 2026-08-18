<?php
require_once 'conexao.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']); 
    $email = trim($_POST['email']); 
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
    try { 
        $stmt->execute([$nome, $email, $senha]); 
        header("Location: login.php?sucesso=1"); 
        exit; 
    } catch (\PDOException $e) { 
        $msg = "E-mail já cadastrado ou erro no registro."; 
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-box">
    <h2>Criar Conta</h2>
    <?php if ($msg): ?><div class="alert"><?= $msg ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group"><label>Nome:</label><input type="text" name="nome" required></div>
        <div class="form-group"><label>E-mail:</label><input type="email" name="email" required></div>
        <div class="form-group"><label>Senha:</label><input type="password" name="senha" required></div>
        <button type="submit" class="btn">Cadastrar</button>
        <p style="margin-top:15px;">Já tem conta? <a href="login.php">Faça Login</a></p>
    </form>
</div>
</body>
</html>