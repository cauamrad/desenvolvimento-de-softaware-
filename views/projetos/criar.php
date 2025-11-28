<?php
include "../../controllers/ProjetoController.php";
include "../../config/db.php";

if($_POST){
    ProjetoController::criar($conn, $_POST["titulo"], $_POST["descricao"], 1);
    header("Location: listar.php");
    exit;
}
?>

<h2>Criar Projeto</h2>

<form method="POST">
    <input name="titulo" placeholder="Título"><br><br>
    <textarea name="descricao" placeholder="Descrição"></textarea><br><br>
    <button>Criar</button>
</form>
