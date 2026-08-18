<?php
require_once '../conexao.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }

$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT * FROM livros WHERE id_livro = ?"); 
$stmt->execute([$id]); 
$livro = $stmt->fetch();

$autores = $pdo->query("SELECT * FROM autores ORDER BY nome ASC")->fetchAll();
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nome ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE livros SET titulo=?, ano_publicacao=?, quantidade=?, id_autor=?, id_categoria=? WHERE id_livro=?");
    $stmt->execute([$_POST['titulo'], $_POST['ano_publicacao'], $_POST['quantidade'], $_POST['id_autor'], $_POST['id_categoria'], $id]);
    header("Location: listar.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Livro</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="form-box">
    <h2>Editar Livro</h2>
    <form method="POST">
        <div class="form-group"><label>Título:</label><input type="text" name="titulo" value="<?= htmlspecialchars($livro['titulo']) ?>" required></div>
        <div class="form-group"><label>Ano:</label><input type="number" name="ano_publicacao" value="<?= $livro['ano_publicacao'] ?>" required></div>
        <div class="form-group"><label>Quantidade:</label><input type="number" name="quantidade" value="<?= $livro['quantidade'] ?>" required></div>
        <div class="form-group"><label>Autor:</label>
            <select name="id_autor">
                <?php foreach ($autores as $a): ?>
                    <option value="<?= $a['id_autor'] ?>" <?= $a['id_autor'] == $livro['id_autor'] ? 'selected' : '' ?>><?= htmlspecialchars($a['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><label>Categoria:</label>
            <select name="id_categoria">
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= $c['id_categoria'] ?>" <?= $c['id_categoria'] == $livro['id_categoria'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn">Atualizar</button>
        <a href="listar.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>
</body>
</html>