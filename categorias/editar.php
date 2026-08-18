<?php 
require_once '../conexao.php'; 
$id = $_GET['id']; 
$stmt = $pdo->prepare("SELECT * FROM categorias WHERE id_categoria = ?"); 
$stmt->execute([$id]); 
$cat = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $stmt = $pdo->prepare("UPDATE categorias SET nome = ? WHERE id_categoria = ?"); 
    $stmt->execute([$_POST['nome'], $id]); 
    header("Location: listar.php"); 
    exit; 
} 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Categoria</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="form-box">
    <h2>Editar Categoria</h2>
    <form method="POST">
        <div class="form-group"><label>Nome:</label><input type="text" name="nome" value="<?= htmlspecialchars($cat['nome']) ?>" required></div>
        <button type="submit" class="btn">Atualizar</button>
        <a href="listar.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>
</body>
</html>