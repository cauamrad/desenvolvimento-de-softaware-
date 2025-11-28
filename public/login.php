<?php
session_start();
include '../config/db.php';

if($_POST){
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        header("Location: index.php");
        exit;
    } else {
        $erro = "Login inválido";
    }
}
?>

<form method='POST'>
    <input type='email' name='email' placeholder='Email'><br>
    <input type='password' name='senha' placeholder='Senha'><br>
    <button type='submit'>Entrar</button>
</form>
<?php if(isset($erro)) echo $erro; ?>