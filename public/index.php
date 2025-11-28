<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
include '../views/header.php';
echo "<h1>Bem-vindo ao Sistema de Projetos</h1>";
include '../views/footer.php';
?>