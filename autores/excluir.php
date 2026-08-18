<?php 
require_once '../conexao.php'; 
if (isset($_GET['id'])) { 
    $stmt = $pdo->prepare("DELETE FROM autores WHERE id_autor = ?"); 
    $stmt->execute([$_GET['id']]); 
} 
header("Location: listar.php"); 
exit; 
?>