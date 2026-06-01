<?php

if (!empty($_GET['id'])) {

    require_once('config.php');

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    $stmtDelete = $conexao->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmtDelete->bind_param("i", $id);
    $stmtDelete->execute();
}

header('Location: sistema.php');

?>
