<?php
include "incs/valida-sessao.php";

require_once "src/UsuarioDAO.php";

$usuario = UsuarioDAO::buscarUsuarioPorId($_SESSION['idusuario']);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Usuários</title>
  <script src="assets/script.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="stylesheet" href="assets/style.css" />
  <link rel="stylesheet" href="assets/modal-perfil.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="body-usuarios">

  <nav class="navegationbar">
    <div class="navegationbar-brand">
      <a href="home.php">
        <img src="uploads/logo.png">
      </a>
    </div>

    <ul class="navegationbar-nav">
      <li><a href="home.php">Início</a></li>
      <li><a href="seguir-usuarios.php">Usuários</a></li>
      <div class="dropdown-custom">
        <button class="dropdown-btn">Contato ▼</button>
        <ul class="dropdown-list">
            <li><a href="#"><i data-lucide="instagram"></i> Instagram</a></li>
            <li><a href="#"><i data-lucide="twitter"></i> X (Twitter)</a></li>
            <li><a href="#"><i data-lucide="github"></i> GitHub</a></li>
            <li><a href="#"><i data-lucide="facebook"></i> Facebook</a></li>
            <li><a href="#"><i data-lucide="youtube"></i> Youtube</a></li>
          </ul>
      </div>
      <li><a href="form-cadastra-postagem.php">Postar</a></li>
      <a href="perfil.php" class="perfil-link">
        <img src="uploads/<?= $usuario["imagem"] ?>" alt="Perfil" class="icone-perfil">
      </a>
    </ul>
  </nav>

  <?php include("incs/sidebar.php"); ?>

  <!-- Conteúdo Principal -->
  <main class="container-usuarios text-center my-5">
    <div class="decor-bg">
      <div class="circle circle-1"></div>
      <div class="circle circle-2"></div>
      <div class="dot dot-1"></div>
      <div class="dot dot-2"></div>
    </div>

    <div class="usuarios-container">
      <h3 class="titulo">Encontre novas Pessoas!</h3>
      

      <form action="" class="busca-usuarios-form mx-auto text-start row" enctype="multipart/form-data">
        <div class="mb-3 col-8">

          <input type="text" class="input-busca" name="nome" placeholder="Digite o nome ou especialização...">

        </div>
        <div class="mb-3 col-4 d-flex align-items-end">
          <button type="submit" class="btn-busca">Buscar</button>
        </div>

        <?php
        if (!isset($_GET['nome'])) {
          $_GET['nome'] = '';
        }

        $usuarios = UsuarioDAO::buscarUsuario($_SESSION['idusuario'], $_GET['nome']);
        foreach ($usuarios as $usuario) {
        ?>

          <div class="usuario-linha">
            <div class="usuario-info">
              <img src="uploads/<?= $usuario["imagem"] ?>" alt="Perfil" class="usuario-foto">
              <div class="usuario-detalhes">
                <h5><?= $usuario['nome'] ?></h5>
                <p><strong>Especialização:</strong> <?= $usuario['especializacao'] ?></p>
                <p><?= $usuario['situacao_nome'] ?></p>
              </div>
            </div>
            <div class="usuario-acoes">
              <?php
              $jaSegue = UsuarioDAO::jaSegue($_SESSION['idusuario'], $usuario['idusuario']);
              if ($jaSegue) {
                echo '<a href="seguirDeixar.php?idseguido=' . $usuario['idusuario'] . '" class="btn-seguindo">Seguindo</a>';
              } else {
                echo '<a href="seguir.php?idseguido=' . $usuario['idusuario'] . '" class="btn-adicionar">Adicionar</a>';
              }
              ?>

            </div>
          </div>
        <?php } ?>
      </form>
    </div>
  </main>



  <?php
  include("incs/footer.php");
  ?>