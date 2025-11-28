<?php
include "../../controllers/UsuarioController.php";
include "../header.php";

$res = UsuarioController::listar($conn);

echo "<a href='criar.php'>Novo usuário</a><br><br>";

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nome</th><th>Email</th><th>Ações</th></tr>";

while($u = $res->fetch_assoc()){
    echo "<tr>
        <td>{$u['id']}</td>
        <td>{$u['nome']}</td>
        <td>{$u['email']}</td>
        <td>
            <a href='editar.php?id={$u['id']}'>Editar</a>
            <a href='excluir.php?id={$u['id']}'>Excluir</a>
        </td>
    </tr>";
}
echo "</table>";

include "../footer.php";
?>
