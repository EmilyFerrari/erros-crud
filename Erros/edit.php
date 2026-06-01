<?php
if (!empty($_GET['id'])) {

  include_once('config.php');
  $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

  $stmt = $conexao->prepare("SELECT * FROM usuarios WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();


  $result = $stmt->get_result();

  //print_r($result);

  if ($result->num_rows >0) {

  $user_data = $result->fetch_assoc();  {

      $nome = $user_data['nome'];
      $senha = $user_data['senha'];
      $email = $user_data['email'];
      $telefone = $user_data['telefone'];
      $genero = $user_data['genero'];
      $data_nascimento = $user_data['data_nascimento'];
      $cidade = $user_data['cidade'];
      $estado = $user_data['estado'];
      $endereco = $user_data['endereco'];

    }
  }else{
    header('Location: sistema.php');
    exit;

  }

}else{
  header('Location: sistema.php');
  exit;

}


 ?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>formulário</title>
    <link rel="shortcut icon" type="imagex/png" href="favicon.ico">
    <link rel="stylesheet" type="text/css" href="editEstilo.css">
  </head>
  <body>
    <b><a href="sistema.php">Voltar</a></b>
    <div class="box">
      <form action="saveEdit.php" method="post">
        <fieldset>
          <legend><b>Formulário de Edição</b></legend>
          <br>
          <div class="inputBox">
            <input type="text" name="nome" id="nome" class="inputUser"
           value="<?= htmlspecialchars($nome) ?>" required>
            <label for="nome" class="labelInput">Nome Completo</label>
            <br><br>
            </div>

            <div class="inputBox">
              <input type="password" name="senha" id="senha" class="inputUser" required="">
              <label for="senha" class="labelInput">Senha</label>
              <br><br>
              </div>

              <div class="inputBox">
                <input type="text" name="email" id="email" class="inputUser"
                required="" value="<?php echo $email ?>">
                <label for="email" class="labelInput">Email</label>
                <br><br>
              </div>

              <div class="inputBox">
                <input type="tel" name="telefone" id="telefone" class="inputUser"
                required="" value="<?php echo $telefone ?>">
                <label for="telefone" class="labelInput">Telefone</label>
              </div>

                <p>Gênero: </p>
                <input type="radio" id="feminino" name="genero" value="feminino"
                required <?php echo ($genero == 'feminino') ? 'checked' : ''; ?>>
                <label for="feminino">Feminino</label>
                <br>
                <input type="radio" id="masculino" name="genero" value="masculino"
                 required <?php echo ($genero == 'masculino') ? 'checked' : ''; ?>>
                <label for="masculino">Masculino</label>
                <br>
                <input type="radio" id="outro" name="genero" value="outro"
               required <?php echo ($genero == 'outro') ? 'checked' : ''; ?>>
                <label for="outro">Outros</label>
                <br><br>

                <label for="data_nascimento"><b>Data de Nascimento</b></label>
                <input type="date" name="data_nascimento" id="data_nascimento" required="" value="<?php echo $data_nascimento ?>">
                <br><br>

                <div class="inputBox">
                  <input type="text" name="cidade" id="cidade" class="inputUser" required="" value="<?php echo $cidade ?>">
                  <label for="cidade" class="labelInput">Cidade</label>
                </div>

                <br><br>

                <div class="inputBox">
                  <input type="text" name="estado" id="estado" class="inputUser" required="" value="<?php echo $estado ?>">
                  <label for="estado" class="labelInput">Estado</label>
                </div>
                <br><br>

                <div class="inputBox">
                  <input type="text" name="endereco" class="labelInput" required="" value="<?php echo $endereco ?>">
                  <label for="endereco" class="labelInput">Endereço</label>
                </div>
                <br><br>
                <input type="hidden" name="id" value="<?php echo $id ?>">
                <input type="submit" name="update" id="update">
        </fieldset>
      </form>

</div>



  </body>
</html>
