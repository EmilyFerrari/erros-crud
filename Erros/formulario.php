<?php
require_once('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $telefone = $_POST['telefone'];
    $genero = $_POST['genero'];
    $data_nascimento = $_POST['data_nascimento'];
    $cidade = $_POST['cidade'];
    $estado = $_POST['estado'];
    $endereco = $_POST['endereco'];

    $stmt = $conexao->prepare("INSERT INTO usuarios
    (nome, senha, email, telefone, genero, data_nascimento, cidade, estado, endereco)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "sssssssss",
        $nome,
        $senha,
        $email,
        $telefone,
        $genero,
        $data_nascimento,
        $cidade,
        $estado,
        $endereco
    );

    if ($stmt->execute()) {
        echo "Cadastro realizado com sucesso!";
    } else {
        echo "Erro: " . $stmt->error;
    }
    if ($stmt->execute()) {
    header('Location: login.php');
    exit;
}
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cadastro</title>
</head>
<body>

<h2>Cadastro de Usuário</h2>

<form method="POST">
    <input type="text" name="nome" placeholder="Nome" required><br><br>

    <input type="email" name="email" placeholder="E-mail" required><br><br>

    <input type="password" name="senha" placeholder="Senha" required><br><br>

    <input type="text" name="telefone" placeholder="Telefone" required><br><br>

    <input type="radio" name="genero" value="Feminino" required> Feminino
    <input type="radio" name="genero" value="Masculino"> Masculino
    <br><br>

    <input type="date" name="data_nascimento" required><br><br>

    <input type="text" name="cidade" placeholder="Cidade" required><br><br>

    <input type="text" name="estado" placeholder="Estado" required><br><br>

    <input type="text" name="endereco" placeholder="Endereço" required><br><br>

    <input type="submit" value="Cadastrar">
</form>

</body>
</html>
