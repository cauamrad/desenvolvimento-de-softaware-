<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
include "../views/header.php";
echo "<h1>Bem-vindo, ".$_SESSION['nome']."</h1>";
echo "<a href='../views/usuarios/listar.php'>Gerenciar Usuários</a><br>";
echo "<a href='../views/projetos/listar.php'>Gerenciar Projetos</a><br>";
echo "<a href='../views/tarefas/listar.php'>Gerenciar Tarefas</a><br>";
include "../views/footer.php";
?>
