<?php
include("incs/valida-sessao.php");
require_once "src/SeguidosDAO.php";
if (isset($_GET["idseguido"])) {    
    SeguidosDAO::deixarDeSeguir($_SESSION["idusuario"], $_GET["idseguido"]);
}
header("location:seguir-usuarios.php");