<?php
require_once 'conexao.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?"); 
    $stmt->execute([trim($_POST['email'])]); 
    $u = $stmt->fetch();
    
    if ($u && password_verify($_POST['senha'], $u['senha'])) { 
        $_SESSION['usuario_id'] = $u['id_usuario']; 
        $_SESSION['usuario_nome'] = $u['nome']; 
        header("Location: dashboard.php"); 
        exit; 
    } else { 
        $msg = "E-mail ou senha incorretos!"; 
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-box">
    <h2>Login</h2>
    <?php if (isset($_GET['sucesso'])): ?>
        <div class="badge badge-qtd" style="display:block;margin-bottom:10px;">Sucesso! Faça Login.</div>
    <?php endif; ?>
    <?php if ($msg): ?><div class="alert"><?= $msg ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group"><label>E-mail:</label><input type="email" name="email" required></div>
        <div class="form-group"><label>Senha:</label><input type="password" name="senha" required></div>
        <button type="submit" class="btn">Entrar</button>
        <p style="margin-top:15px;">Não possui conta? <a href="cadastro.php">Cadastre-se</a></p>
    </form>
</div>
</body>
</html>