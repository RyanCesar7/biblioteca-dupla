<?php 
require_once '../conexao.php'; 
if (isset($_GET['id'])) { 
    $stmt = $pdo->prepare("DELETE FROM categorias WHERE id_categoria = ?"); 
    $stmt->execute([$_GET['id']]); 
} 
header("Location: listar.php"); 
exit; 
?>