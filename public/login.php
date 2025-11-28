<?php
session_start();
include "../config/db.php";

if($_POST){
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
    $res = $conn->query($sql);

    if($res->num_rows === 1){
        $u = $res->fetch_assoc();
        $_SESSION["user_id"] = $u["id"];
        $_SESSION["nome"] = $u["nome"];
        header("Location: index.php");
        exit;
    } else {
        $erro = "Login inválido!";
    }
}
?>
<form method="POST">
    <input type="email" name="email" placeholder="E-mail"><br>
    <input type="password" name="senha" placeholder="Senha"><br>
    <button type="submit">Entrar</button>
</form>
<?php if(isset($erro)) echo $erro; ?>
