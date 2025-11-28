<?php
include "../../controllers/TarefaController.php";
include "../../config/db.php";
include "../header.php";

$res = TarefaController::listar($conn);

echo "<h2>Tarefas</h2>";
echo "<a href='criar.php'>Criar nova tarefa</a><br><br>";

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Título</th><th>Descrição</th><th>Status</th><th>ID Projeto</th><th>Ações</th></tr>";

while($t = $res->fetch_assoc()){
    echo "<tr>
        <td>{$t['id']}</td>
        <td>{$t['titulo']}</td>
        <td>{$t['descricao']}</td>
        <td>{$t['status']}</td>
        <td>{$t['id_projeto']}</td>
        <td>
            <a href='editar.php?id={$t['id']}'>Editar</a> | 
            <a href='excluir.php?id={$t['id']}'>Excluir</a>
        </td>
    </tr>";
}

echo "</table>";

include "../footer.php";
?>
