<?php
require_once '../conexao.php';

if (!isset($_SESSION['usuario_id'])) { 
    header("Location: ../login.php"); 
    exit; 
}

// Lógica para registrar devolução
if (isset($_GET['devolver_id'])) { 
    $stmt = $pdo->prepare("UPDATE emprestimos SET data_devolucao = CURDATE() WHERE id_emprestimo = ?"); 
    $stmt->execute([$_GET['devolver_id']]); 
    header("Location: listar.php"); 
    exit; 
}

$sql = "SELECT e.id_emprestimo, u.nome AS usuario, u.email, l.titulo, a.nome AS autor, c.nome AS categoria, e.data_emprestimo, e.data_devolucao 
        FROM emprestimos e 
        INNER JOIN usuarios u ON e.id_usuario = u.id_usuario 
        INNER JOIN livros l ON e.id_livro = l.id_livro 
        INNER JOIN autores a ON l.id_autor = a.id_autor 
        INNER JOIN categorias c ON l.id_categoria = c.id_categoria 
        ORDER BY e.id_emprestimo DESC";
$emprestimos = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Empréstimos</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <nav>
        <a href="../dashboard.php">Dashboard</a>
        <a href="../livros/listar.php">Livros</a>
        <a href="../autores/listar.php">Autores</a>
        <a href="../categorias/listar.php">Categorias</a>
        <a href="listar.php">Empréstimos</a>
    </nav>
    <h2>Empréstimos <a href="cadastro.php" class="btn btn-sm">+ Novo Empréstimo</a></h2><br>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Usuário</th>
                    <th>E-mail</th>
                    <th>Livro</th>
                    <th>Autor</th>
                    <th>Categoria</th>
                    <th>Empréstimo</th>
                    <th>Devolução</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($emprestimos as $emp): ?>
                <tr>
                    <td><?= htmlspecialchars($emp['usuario']) ?></td>
                    <td><?= htmlspecialchars($emp['email']) ?></td>
                    <td><strong><?= htmlspecialchars($emp['titulo']) ?></strong></td>
                    <td><?= htmlspecialchars($emp['autor']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($emp['categoria']) ?></span></td>
                    <td><?= date('d/m/Y', strtotime($emp['data_emprestimo'])) ?></td>
                    <td>
                        <?= $emp['data_devolucao'] 
                            ? date('d/m/Y', strtotime($emp['data_devolucao'])) 
                            : '<span class="alert" style="padding:2px 6px;">Aberto</span>' ?>
                    </td>
                    <td>
                        <?php if (!$emp['data_devolucao']): ?>
                            <a href="listar.php?devolver_id=<?= $emp['id_emprestimo'] ?>" class="btn btn-sm" onclick="return confirm('Confirmar devolução?')">Devolver</a>
                        <?php endif; ?>
                        <a href="excluir.php?id=<?= $emp['id_emprestimo'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja apagar este registro?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>