<?php
include "../config/db.php";

class UsuarioController {

    public static function listar($conn){
        return $conn->query("SELECT * FROM usuarios");
    }

    public static function criar($conn, $nome, $email, $senha){
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome','$email','$senha')";
        return $conn->query($sql);
    }

    public static function buscar($conn, $id){
        return $conn->query("SELECT * FROM usuarios WHERE id=$id")->fetch_assoc();
    }

    public static function editar($conn, $id, $nome, $email, $senha){
        return $conn->query("UPDATE usuarios SET nome='$nome', email='$email', senha='$senha' WHERE id=$id");
    }

    public static function excluir($conn, $id){
        return $conn->query("DELETE FROM usuarios WHERE id=$id");
    }
}
?>
