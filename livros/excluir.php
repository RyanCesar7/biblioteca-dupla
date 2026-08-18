<?php
require_once '../conexao.php';
if (isset($_GET['id'])) { 
    $stmt = $pdo->prepare("DELETE FROM livros WHERE id_livro = ?"); 
    $stmt->execute([$_GET['id']]); 
}
header("Location: listar.php");
exit;
?>