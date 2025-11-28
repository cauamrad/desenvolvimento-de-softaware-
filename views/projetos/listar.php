<?php
include "../../controllers/ProjetoController.php";
include "../../config/db.php";
include "../header.php";

$res = ProjetoController::listar($conn);

echo "<h2>Projetos</h2>";
echo "<a href='criar.php'>Criar novo projeto</a><br><br>";

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Título</th><th>Descrição</th><th>Ações</th></tr>";

while($p = $res->fetch_assoc()){
    echo "<tr>
        <td>{$p['id']}</td>
        <td>{$p['titulo']}</td>
        <td>{$p['descricao']}</td>
        <td>
            <a href='editar.php?id={$p['id']}'>Editar</a> | 
            <a href='excluir.php?id={$p['id']}'>Excluir</a>
        </td>
    </tr>";
}

echo "</table>";

include "../footer.php";
?>
