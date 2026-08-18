<?php
require_once '../conexao.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }

$autores = $pdo->query("SELECT * FROM autores ORDER BY nome ASC")->fetchAll();
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nome ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO livros (titulo, ano_publicacao, quantidade, id_autor, id_categoria) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['titulo'], $_POST['ano_publicacao'], $_POST['quantidade'], $_POST['id_autor'], $_POST['id_categoria']]);
    header("Location: listar.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Novo Livro</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="form-box">
    <h2>Cadastrar Livro</h2>
    <form method="POST">
        <div class="form-group"><label>Título:</label><input type="text" name="titulo" required></div>
        <div class="form-group"><label>Ano:</label><input type="number" name="ano_publicacao" required></div>
        <div class="form-group"><label>Quantidade:</label><input type="number" name="quantidade" required></div>
        <div class="form-group"><label>Autor:</label>
            <select name="id_autor">
                <?php foreach ($autores as $a): ?><option value="<?= $a['id_autor'] ?>"><?= htmlspecialchars($a['nome']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><label>Categoria:</label>
            <select name="id_categoria">
                <?php foreach ($categorias as $c): ?><option value="<?= $c['id_categoria'] ?>"><?= htmlspecialchars($c['nome']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn">Salvar</button>
        <a href="listar.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>
</body>
</html>