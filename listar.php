<?php
require_once '../conexao.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: ../login.php"); exit; }

$livros = $pdo->query("SELECT l.*, a.nome AS autor, c.nome AS categoria FROM livros l INNER JOIN autores a ON l.id_autor = a.id_autor INNER JOIN categorias c ON l.id_categoria = c.id_categoria ORDER BY l.id_livro DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Livros</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <nav>
        <a href="../dashboard.php">Dashboard</a>
        <a href="listar.php">Livros</a>
        <a href="../autores/listar.php">Autores</a>
        <a href="../categorias/listar.php">Categorias</a>
        <a href="../emprestimos/listar.php">Empréstimos</a>
    </nav>
    <h2>Livros <a href="cadastro.php" class="btn btn-sm">+ Novo Livro</a></h2><br>
    <div class="table-container">
        <table>
            <thead><tr><th>ID</th><th>Título</th><th>Autor</th><th>Categoria</th><th>Ano</th><th>Qtd</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($livros as $l): ?>
                <tr>
                    <td>#<?= $l['id_livro'] ?></td>
                    <td><strong><?= htmlspecialchars($l['titulo']) ?></strong></td>
                    <td><?= htmlspecialchars($l['autor']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($l['categoria']) ?></span></td>
                    <td><?= $l['ano_publicacao'] ?></td>
                    <td><span class="badge badge-qtd"><?= $l['quantidade'] ?></span></td>
                    <td>
                        <a href="editar.php?id=<?= $l['id_livro'] ?>" class="btn btn-sm">Editar</a>
                        <a href="excluir.php?id=<?= $l['id_livro'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>