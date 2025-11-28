<?php
include "../../controllers/TarefaController.php";
include "../../config/db.php";

$id = $_GET["id"];
TarefaController::excluir($conn, $id);

header("Location: listar.php");
exit;
?>
