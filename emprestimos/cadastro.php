<?php
require_once '../conexao.php';

$usuarios = $pdo->query("SELECT * FROM usuarios ORDER BY nome ASC")->fetchAll();
$livros = $pdo->query("SELECT * FROM livros WHERE quantidade > 0 ORDER BY titulo ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO emprestimos (id_usuario, id_livro, data_emprestimo) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['id_usuario'], $_POST['id_livro'], $_POST['data_emprestimo']]);
    header("Location: listar.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Novo Empréstimo</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="form-box">
    <h2>Registrar Empréstimo</h2>
    <form method="POST">
        <div class="form-group"><label>Usuário:</label>
            <select name="id_usuario">
                <?php foreach ($usuarios as $u): ?><option value="<?= $u['id_usuario'] ?>"><?= htmlspecialchars($u['nome']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><label>Livro:</label>
            <select name="id_livro">
                <?php foreach ($livros as $l): ?><option value="<?= $l['id_livro'] ?>"><?= htmlspecialchars($l['titulo']) ?> (Disponível: <?= $l['quantidade'] ?>)</option><?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><label>Data:</label><input type="date" name="data_emprestimo" value="<?= date('Y-m-d') ?>" required></div>
        <button type="submit" class="btn">Registrar</button>
        <a href="listar.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>
</body>
</html>