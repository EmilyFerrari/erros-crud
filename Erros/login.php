<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>SENAI | CRUD - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="shortcut icon" type="imagex/png" href="favicon.ico">
    <link rel="stylesheet" href="login.css">
  </head>
  <body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  		<div class="container-fluid">
    		<span class="navbar-brand mb-0 h1">SISTEMA | LOGIPRO</span>
  		</div>
  		<div class="d-flex">
        <a href="index.php" type="button" class="btn btn-primary me-5">BOTÃO01</a>
        <a href="project.php" type="button" class="btn btn-info me-5">BOTÃO01</a>
        <a href="home.php" type="button" class="btn btn-warning me-5">Sistema|CRUD</a>

      </div>
	</nav>

  <img src="note.png" class="a">
  <div class="teste">
    <h1>Entrar:</h1>
    <form action="testLogin.php" method="post">
      <input type="text" name="email"placeholder="E-mail">
      <br><br>
      <input type="password" name="senha" placeholder="senha">
      <br><br>
      <input class="inputSubmit" type="submit" name="submit" value="Enviar">
    </form>
  </div>
</body>
</html>
