<?php
session_start();
require_once "src/PostagensDAO.php";

if (isset($_POST['idpostagem'])) {
    $idpostagem = $_POST['idpostagem'];
    $idusuario = $_SESSION['idusuario'];

    if (PostagensDAO::excluirPostagem($idpostagem, $idusuario)) {
        header('Location: perfil.php?delete=success');
    } else {
        header('Location: perfil.php?delete=error');
    }
}
?>
