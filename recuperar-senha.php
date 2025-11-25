<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="assets/script.js"></script>
    <link rel="stylesheet" href="assets/style.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="body-login">

    <nav class="navegationbar">
    <div class="navegationbar-brand">
      <a href="index.php">
        <img src="logo.png">
      </a>
    </div>

    <ul class="navegationbar-nav">
      <li><a href="index.php">Início</a></li>
      <li><a href="seguir-usuarios.php">Usuários</a></li>
      <li><a href="contato.php">Contato</a></li>
      <a href="perfil.php" class="perfil-link">
        <img src="uploads/perfil-padrao.webp" alt="Perfil" class="icone-perfil">
      </a>
    </ul>
  </nav>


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
                echo 'Preencha os campos abaixo para renovar a senha';
                echo '</div>';
            }
            ?>
            <form action="efetua-login.php">
                <input type="email" placeholder="e-mail" required>
                <input type="password" placeholder="senha" required>
                <input type="password" placeholder="digite novamente a senha" required>
                <button type="submit">atualizar senha</button>
            </form>

        </main>
    </div>

<?php
include("incs/footer.php");
?>