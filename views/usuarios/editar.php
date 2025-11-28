<?php
include "../../controllers/UsuarioController.php";

$id = $_GET["id"];
$u = UsuarioController::buscar($conn, $id);

if($_POST){
    UsuarioController::editar($conn, $id, $_POST["nome"], $_POST["email"], $_POST["senha"]);
    header("Location: listar.php");
    exit;
}
?>

<form method="POST">
    <input name="nome" value="<?= $u['nome'] ?>"><br>
    <input name="email" value="<?= $u['email'] ?>"><br>
    <input name="senha" value="<?= $u['senha'] ?>"><br>
    <button>Salvar</button>
</form>
