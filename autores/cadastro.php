<?php 
require_once '../conexao.php'; 
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $stmt = $pdo->prepare("INSERT INTO autores (nome) VALUES (?)"); 
    $stmt->execute([$_POST['nome']]); 
    header("Location: listar.php"); 
    exit; 
} 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Novo Autor</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="form-box">
    <h2>Cadastrar Autor</h2>
    <form method="POST">
        <div class="form-group"><label>Nome:</label><input type="text" name="nome" required></div>
        <button type="submit" class="btn">Salvar</button>
        <a href="listar.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>
</body>
</html>