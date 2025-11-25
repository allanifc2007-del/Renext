<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastro de Usuário</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

  <!-- CSS Personalizado -->
  <link rel="stylesheet" href="assets/style.css">
  <script src="assets/script.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="body-cadastro">

  <div class="decor-bg">
    <div class="circle circle-1"></div>
    <div class="circle circle-2"></div>
    <div class="dot dot-1"></div>
    <div class="dot dot-2"></div>
  </div>


  <nav class="navegationbar">
    <div class="navegationbar-brand">
      <a href="index.php">
        <img src="uploads/logo.png">
      </a>
    </div>

    <ul class="navegationbar-nav">
      <li><a href="index.php">Início</a></li>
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
        <img src="uploads/perfil-padrao.webp" alt="Perfil" class="icone-perfil">
      </a>
    </ul>
  </nav>

  <?php include("incs/sidebar.php"); ?>


  <!-- Conteúdo Principal -->
  <div class="center-container">

    <main class="cadastro-container mt-5">
      <h2>Cadastro de Usuário</h2>
      <p class="p">Preencha os campos abaixo para criar sua conta.</p>

      <form action="cadastra-usuario.php" method="post" enctype="multipart/form-data">
        <div class="row g-3 text-start">

          <!-- Coluna 1 -->
          <div class="col-md-6">
            <label class="form-label text-light">Email</label>
            <input type="email" class="" name="email" placeholder="Email" required>
          </div>

          <div class="col-md-6">
            <label class="form-label text-light">Senha</label>
            <input type="password" class="" name="senha" placeholder="Senha" required>
          </div>

          <div class="col-md-6">
            <label class="form-label text-light">Nome</label>
            <input type="text" class="" name="nome" placeholder="Nome" required>
          </div>

          <div class="col-md-6">
            <label class="form-label text-light">Idade</label>
            <input type="number" class="" name="idade" placeholder="Idade" required>
          </div>

          <div class="col-md-6">
            <label class="form-label text-light">Escolha uma Opção</label>
            <select name="situacao" class="form-select" onchange="verificaSituacao(event)">
              <?php
              require_once "src/SituacaoDAO.php";
              $situacao = SituacaoDAO::listar();
              foreach ($situacao as $situacao) {
              ?>
                <option value="<?= $situacao['idsituacao'] ?>"> <?= $situacao['nomesituacao'] ?></option>
              <?php } ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label text-light">Especialização</label>
            <input type="text" id="especializacao" class="" name="especializacao"
              placeholder="Especialização" disabled>
          </div>

          <div class="col-12">
            <label for="imagem" class="form-label text-light">Foto de Perfil</label>
            <input type="file" name="imagem" id="imagem" class="">
          </div>

          <div class="col-12">
            <button type="submit">Cadastrar</button>
          </div>

        </div>
      </form>
    </main>
  </div>

  <?php
  include("incs/footer.php");
  ?>