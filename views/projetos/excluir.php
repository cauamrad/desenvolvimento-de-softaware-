<?php
include "../../controllers/ProjetoController.php";
include "../../config/db.php";

$id = $_GET["id"];
ProjetoController::excluir($conn, $id);

header("Location: listar.php");
exit;
?>
