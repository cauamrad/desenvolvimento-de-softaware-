<?php
include "../config/db.php";

class TarefaController {

    public static function listar($conn){
        return $conn->query("SELECT * FROM tarefas");
    }

    public static function criar($conn, $titulo, $descricao, $id_projeto){
        $sql = "INSERT INTO tarefas (titulo, descricao, id_projeto)
                VALUES ('$titulo','$descricao',$id_projeto)";
        return $conn->query($sql);
    }

    public static function buscar($conn, $id){
        return $conn->query("SELECT * FROM tarefas WHERE id=$id")->fetch_assoc();
    }

    public static function editar($conn, $id, $titulo, $descricao, $status){
        return $conn->query("UPDATE tarefas SET 
            titulo='$titulo', descricao='$descricao', status='$status'
            WHERE id=$id");
    }

    public static function excluir($conn, $id){
        return $conn->query("DELETE FROM tarefas WHERE id=$id");
    }
}
?>
