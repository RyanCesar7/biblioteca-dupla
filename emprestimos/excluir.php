<?php
require_once '../conexao.php';

if (!isset($_SESSION['usuario_id'])) { 
    header("Location: ../login.php"); 
    exit; 
}

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM emprestimos WHERE id_emprestimo = ?");
    $stmt->execute([$_GET['id']]);
}

header("Location: listar.php");
exit;
?>