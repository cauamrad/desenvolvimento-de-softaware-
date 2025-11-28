<?php
include "../../controllers/ProjetoController.php";
include "../../config/db.php";

$id = $_GET["id"];
$p = ProjetoController::buscar($conn, $id);

if($_POST){
    ProjetoController::editar($conn, $id, $_POST["titulo"], $_POST["descricao"]);
    header("Location: listar.php");
    exit;
}
?>

<h2>Editar Projeto</h2>

<form method="POST">
    <input name="titulo" value="<?= $p['titulo'] ?>"><br><br>
    <textarea name="descricao"><?= $p['descricao'] ?></textarea><br><br>
    <button>Salvar</button>
</form>
