<?php
session_start();
include_once('config.php');

if (isset($_POST['submit'])) {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $stmt = $conexao->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $usuario = $result->fetch_assoc();

        if (password_verify($senha, $usuario['senha'])) {

            $_SESSION['email'] = $usuario['email'];

            header('Location: sistema.php');
            exit;

        } else {

            echo "Senha incorreta!";
        }

    } else {

        echo "E-mail não encontrado!";
    }
}
?>
