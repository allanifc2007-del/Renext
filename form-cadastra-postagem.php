<?php
include "incs/valida-sessao.php";
require_once "src/PostagensDAO.php";
$usuario = PostagensDAO::buscarUsuarioPorId($_SESSION['idusuario']);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <script src="assets/script.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="stylesheet" href="assets/style.css" />
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="body-postagem">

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
        <img src="uploads/<?=$usuario["imagem"]?>" alt="Perfil" class="icone-perfil">
      </a>
    </ul>
  </nav>
    
  <?php include("incs/sidebar.php"); ?>

  <title>Postar</title>
  <!-- Conteúdo Principal -->
  <div class="center-container">

    <main class="postagem-container mt-5">

    <div class="decor-bg">
      <div class="circle circle-1"></div>
      <div class="circle circle-2"></div>
      <div class="dot dot-1"></div>
      <div class="dot dot-2"></div>
    </div>

      <h2 class="titulo">Bem-vindo!</h2>
      <p class="p">Poste Alguma Coisa.</p>
      <form action="cadastra-postagem.php" method="post" class="row" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label text-light">Texto</label>
          <textarea name="texto" placeholder="Insira seu texto..." required></textarea>

        </div>
        <div class="filtro-container">
          <label class="form-label text-light">Visibilidade</label>
          <select name="publico" class="form-select">
            <option value="publico">Público</option>
            <option value="privado">Privado</option>
          </select>
        </div>

        <img id="output" style="width:100%;height:250px;padding:10px 10px 10px 10px;" />
        <br>
        <br>
        <input type="file" name="imagem" id="img" accept="image/jpg, image/jpeg, image/png" onchange="loadFile(event)" />
        <br /><br />


        <button type="submit">Cadastrar</button>
      </form>
    </main>
  </div>

<?php
include("incs/footer.php");
?>