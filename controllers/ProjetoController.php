<?php
include "../config/db.php";

class ProjetoController {

    public static function listar($conn){
        return $conn->query("SELECT * FROM projetos");
    }

    public static function criar($conn, $titulo, $descricao, $id_usuario){
        $sql = "INSERT INTO projetos (titulo, descricao, id_usuario)
                VALUES ('$titulo','$descricao',$id_usuario)";
        return $conn->query($sql);
    }

    public static function buscar($conn, $id){
        return $conn->query("SELECT * FROM projetos WHERE id=$id")->fetch_assoc();
    }

    public static function editar($conn, $id, $titulo, $descricao){
        return $conn->query("UPDATE projetos SET titulo='$titulo', descricao='$descricao' WHERE id=$id");
    }

    public static function excluir($conn, $id){
        return $conn->query("DELETE FROM projetos WHERE id=$id");
    }
}
?>
