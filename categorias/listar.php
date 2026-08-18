<?php 
require_once '../conexao.php'; 
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY id_categoria DESC")->fetchAll(); 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Categorias</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <nav>
        <a href="../dashboard.php">Dashboard</a>
        <a href="../livros/listar.php">Livros</a>
        <a href="../autores/listar.php">Autores</a>
        <a href="listar.php">Categorias</a>
        <a href="../emprestimos/listar.php">Empréstimos</a>
    </nav>
    <h2>Categorias <a href="cadastro.php" class="btn btn-sm">+ Nova Categoria</a></h2><br>
    <div class="table-container">
        <table>
            <thead><tr><th>ID</th><th>Nome</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($categorias as $c): ?>
                <tr>
                    <td>#<?= $c['id_categoria'] ?></td>
                    <td><?= htmlspecialchars($c['nome']) ?></td>
                    <td>
                        <a href="editar.php?id=<?= $c['id_categoria'] ?>" class="btn btn-sm">Editar</a>
                        <a href="excluir.php?id=<?= $c['id_categoria'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>