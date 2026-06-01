<?php
include_once('config.php');

if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $senha = $_POST['senha'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $genero = $_POST['genero'];
    $data_nascimento = $_POST['data_nascimento'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $endereco = $_POST['endereco'];

    // CORREÇÃO: Query protegida com Prepared Statements
    $stmt = $conexao->prepare("UPDATE usuarios SET nome=?, senha=?, email=?, telefone=?, genero=?, data_nascimento=?, cidade=?, estado=?, endereco=? WHERE id=?");
    $stmt->bind_param("sssssssssi", $nome, $senha, $email, $telefone, $genero, $data_nascimento, $cidade, $estado, $endereco, $id);

    $stmt->execute();
    $stmt->close();

    // CORREÇÃO: O redirecionamento idealmente deve acontecer após a conclusão do bloco lógico de atualização
    header('Location: sistema.php');
    exit;
} else {
    header('Location: sistema.php');
    exit;
}
?>
