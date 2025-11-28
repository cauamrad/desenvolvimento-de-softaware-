<?php
include "../../controllers/TarefaController.php";
include "../../config/db.php";

if($_POST){
    TarefaController::criar($conn, $_POST["titulo"], $_POST["descricao"], $_POST["id_projeto"]);
    header("Location: listar.php");
    exit;
}
?>

<h2>Criar Tarefa</h2>

<form method="POST">
    <input name="titulo" placeholder="Título"><br><br>
    <textarea name="descricao" placeholder="Descrição"></textarea><br><br>
    <input name="id_projeto" placeholder="ID do Projeto"><br><br>
    <button>Criar</button>
</form>
