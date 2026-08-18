<?php
require_once 'conexao.php';
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }

$totalLivros = $pdo->query("SELECT COUNT(*) FROM livros")->fetchColumn();
$totalAutores = $pdo->query("SELECT COUNT(*) FROM autores")->fetchColumn();
$totalUsuarios = $pdo->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
$totalEmprestimos = $pdo->query("SELECT COUNT(*) FROM emprestimos")->fetchColumn();
$totalExemplares = $pdo->query("SELECT SUM(quantidade) FROM livros")->fetchColumn();
$livrosEmprestados = $pdo->query("SELECT COUNT(*) FROM emprestimos WHERE data_devolucao IS NULL")->fetchColumn();
$catQtd = $pdo->query("SELECT c.nome AS categoria, COUNT(l.id_livro) AS total FROM categorias c LEFT JOIN livros l ON c.id_categoria = l.id_categoria GROUP BY c.id_categoria, c.nome")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <nav>
        <div><strong>📚 Biblioteca</strong></div>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="livros/listar.php">Livros</a>
            <a href="autores/listar.php">Autores</a>
            <a href="categorias/listar.php">Categorias</a>
            <a href="emprestimos/listar.php">Empréstimos</a>
            <a href="logout.php" style="color:#e74c3c;">Sair (<?= htmlspecialchars($_SESSION['usuario_nome']) ?>)</a>
        </div>
    </nav>
    <header><h1>Painel de Controle</h1></header>
    <div class="stats">
        <div class="card"><h3><?= $totalLivros ?></h3><p>Títulos</p></div>
        <div class="card"><h3><?= $totalAutores ?></h3><p>Autores</p></div>
        <div class="card"><h3><?= $totalUsuarios ?></h3><p>Usuários</p></div>
        <div class="card"><h3><?= $totalEmprestimos ?></h3><p>Empréstimos</p></div>
        <div class="card"><h3><?= $totalExemplares ?></h3><p>Estoque Total</p></div>
        <div class="card"><h3><?= $livrosEmprestados ?></h3><p>Empréstimos Ativos</p></div>
    </div>
    <h3>📊 Quantidade de Livros por Categoria</h3>
    <div class="table-container" style="margin-top:15px;">
        <table>
            <thead><tr><th>Categoria</th><th>Quantidade</th></tr></thead>
            <tbody>
            <?php foreach ($catQtd as $cat): ?>
                <tr>
                    <td><?= htmlspecialchars($cat['categoria']) ?></td>
                    <td><span class="badge badge-qtd"><?= $cat['total'] ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>