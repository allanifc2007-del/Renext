<?php
include "incs/valida-sessao.php";
require_once "src/PostagensDAO.php";

PostagensDAO::cadastrarPostagem($_POST, $_SESSION["idusuario"]);

header("Location: home.php");
?>