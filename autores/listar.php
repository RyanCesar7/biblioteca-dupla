<?php 
require_once '../conexao.php'; 
$autores = $pdo->query("SELECT * FROM autores ORDER BY id_autor DESC")->fetchAll(); 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Autores</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <nav>
        <a href="../dashboard.php">Dashboard</a>
        <a href="../livros/listar.php">Livros</a>
        <a href="listar.php">Autores</a>
        <a href="../categorias/listar.php">Categorias</a>
        <a href="../emprestimos/listar.php">Empréstimos</a>
    </nav>
    <h2>Autores <a href="cadastro.php" class="btn btn-sm">+ Novo Autor</a></h2><br>
    <div class="table-container">
        <table>
            <thead><tr><th>ID</th><th>Nome</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($autores as $a): ?>
                <tr>
                    <td>#<?= $a['id_autor'] ?></td>
                    <td><?= htmlspecialchars($a['nome']) ?></td>
                    <td>
                        <a href="editar.php?id=<?= $a['id_autor'] ?>" class="btn btn-sm">Editar</a>
                        <a href="excluir.php?id=<?= $a['id_autor'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>