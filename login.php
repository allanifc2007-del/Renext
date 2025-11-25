<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="assets/script.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="stylesheet" href="assets/style.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>




<body class="body-login">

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


  <div class="center-container">

    <main class="login-container">
      <h1>Renext</h1>
      <?php
      session_start();
      if (isset($_SESSION['msg'])) {
        echo '<div class="alert-button-danger" role="alert">';
        echo $_SESSION['msg'];
        unset($_SESSION['msg']);
        echo '</div>';
      } else {
        echo '<div class="alert-button-info" role="alert">';
        echo 'Preencha os campos abaixo para entrar';
        echo '</div>';
      }
      ?>
      <form action="efetua-login.php" method="POST">
        <input type="email" name="email" placeholder="e-mail" required>
        <input type="password" name="senha" placeholder="senha" required>
        <button type="submit">fazer login</button>
      </form>
      <p class="p">OU</p>
      <div class="links">
        <p><a href="recuperar-senha.php">esqueceu a senha?</a></p>
        <p>não tem conta? <a href="form-cadastro-usuario.php">crie uma</a></p>
      </div>
    </main>
  </div>

  <?php
  include("incs/footer.php");
  ?>