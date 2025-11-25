<?php
    session_start();
    require "src/PostagensDAO.php";
        
    PostagensDAO::cadastrarPostagem($_POST, $_SESSION["idusuario"]);
    $_SESSION['msg'] = "Postagem cadastrado com sucesso!";
    header("Location: perfil.php");
?>