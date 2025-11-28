<?php
include "../../controllers/UsuarioController.php";

if($_POST){
    UsuarioController::criar($conn, $_POST["nome"], $_POST["email"], $_POST["senha"]);
    header("Location: listar.php");
    exit;
}
?>

<form method="POST">
    <input name="nome" placeholder="Nome"><br>
    <input name="email" placeholder="Email"><br>
    <input name="senha" placeholder="Senha"><br>
    <button>Cadastrar</button>
</form>
