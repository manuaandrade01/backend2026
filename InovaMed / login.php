<?php
include("conexao.php");

if ($_POST) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
    $resultado = $conn->query($sql);

    if ($resultado->num_rows > 0) {
        header("Location: dashboard.php");
    } else {
        echo "Login inválido";
    }
}
?>

<form method="POST">
    <h2>Login InovaMed</h2>
    Email: <input type="text" name="email"><br><br>
    Senha: <input type="password" name="senha"><br><br>
    <button type="submit">Entrar</button>
</form>