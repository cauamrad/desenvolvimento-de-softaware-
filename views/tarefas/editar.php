<?php
include "../../controllers/TarefaController.php";
include "../../config/db.php";

$id = $_GET["id"];
$t = TarefaController::buscar($conn, $id);

if($_POST){
    TarefaController::editar(
        $conn,
        $id,
        $_POST["titulo"],
        $_POST["descricao"],
        $_POST["status"]
    );
    header("Location: listar.php");
    exit;
}
?>

<h2>Editar Tarefa</h2>

<form method="POST">
    <input name="titulo" value="<?= $t['titulo'] ?>"><br><br>
    <textarea name="descricao"><?= $t['descricao'] ?></textarea><br><br>
    <select name="status">
        <option <?= $t['status']=='pendente'?'selected':'' ?>>pendente</option>
        <option <?= $t['status']=='andamento'?'selected':'' ?>>andamento</option>
        <option <?= $t['status']=='concluida'?'selected':'' ?>>concluida</option>
    </select><br><br>
    <button>Salvar</button>
</form>
