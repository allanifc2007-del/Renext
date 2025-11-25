<?php
include "incs/valida-sessao.php";
require_once "src/PostagensDAO.php";


// Função que exibe "Cliente" se a especialização for nula ou vazia
function mostrarEspecializacao($especializacao)
{
  return !empty($especializacao) ? htmlspecialchars($especializacao) : "Cliente";
}


$postagens = PostagensDAO::listarTodasPublicas();
$usuario = PostagensDAO::buscarUsuarioPorId($_SESSION['idusuario']);
$idLogado = $_SESSION['idusuario'];


// Verifica se há filtro de postagens
$filtro = isset($_GET['filtro']) ? $_GET['filtro'] : 'todos';

switch ($filtro) {
  case 'all':
    $postagens = PostagensDAO::listarTodasPublicas();
    break;
  case 'publico':
    $postagens = PostagensDAO::listarTimelinePublicas($idLogado);
    break;
  case 'privado':
    $postagens = PostagensDAO::listarTimelinePrivadas($idLogado);
    break;
  default:
    $postagens = PostagensDAO::listarTimeline($idLogado);
    break;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="assets/script.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="stylesheet" href="assets/style.css" />
  <link rel="stylesheet" href="assets/modal-perfil.css">
  <title>Home</title>
</head>

<body class="body-feed">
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
  <script>
    lucide.createIcons();
  </script>

  <main class="feed-container my-5">
    <!-- FILTRO DE POSTAGENS -->
    <div class="filtro-container">
      <form method="GET" class="filtro-form">

        <select name="filtro" class="form-select" onchange="this.form.submit()">
          <option value="all" <?= $filtro === 'all' ? 'selected' : '' ?>>Todas as Postagens</option>
          <option value="todos" <?= $filtro === 'todos' ? 'selected' : '' ?>>Todas as Postagens dos Amigos</option>
          <option value="publico" <?= $filtro === 'publico' ? 'selected' : '' ?>>Todas Públicas dos Amigos</option>
          <option value="privado" <?= $filtro === 'privado' ? 'selected' : '' ?>>Todas Privadas dos Amigos</option>
        </select>
      </form>
    </div>




    <?php if ($postagens): ?>
      <?php foreach ($postagens as $p): ?>

        <div class="card-postagem mb-4 shadow-sm">
          <div class="card-content">
            <div class="post-info">
              <div class="autor">
                <a href="javascript:void(0);" class="perfil-link" onclick="abrirModalPerfil(<?= $p['idusuario'] ?>)">
                  <img src="uploads/<?= $p['imagem'] ?>" alt="Perfil" class="usuario-foto">
                </a>


                <div class="autor-detalhes">
                  <div class="autor-linha">
                    <div class="autor-info-esquerda">
                      <strong><?= htmlspecialchars($p['nome']) ?>

                        <?php
                        $jaSegue = PostagensDAO::jaSegue($_SESSION['idusuario'], $p['idusuario']);

                        if ($_SESSION['idusuario'] === $p['idusuario']) {
                          // Usuário não pode seguir a si mesmo
                          echo '<a href="perfil.php" class="btn-follow"><i data-lucide="circle-user-round"></i></a>';
                        } else if ($jaSegue) {
                          // Já está seguindo
                          echo '<a href="seguirDeixar.php?idseguido=' . $p['idusuario'] . '" class="btn-follow-off" disabled><i data-lucide="user-round-check"></i></a>';
                        } else {
                          // Pode seguir
                          echo '<a href="seguir.php?idseguido=' . $p['idusuario'] . '" class="btn-follow"><i data-lucide="user-round-plus"></i></a>';
                        }
                        ?>


                        <br>
                        <script>
                          lucide.createIcons();
                        </script>
                        <small><?= date("d/m/Y H:i", strtotime($p['criado_em'])) ?></small><br>
                        <small><?= mostrarEspecializacao($p['especializacao']) ?></small>
                    </div>

                    <div class="autor-info-direita">
                      <span class="badge badge-privacidade <?= $p['publico'] === 'público' ? 'publico' : 'privado' ?>">
                        <?= htmlspecialchars($p['publico']) ?>
                      </span>
                      <div class="dropdown-custom">
                        <button class="dropdown-btn">Contato ▼</button>
                        <ul class="dropdown-list">
                          <li><a href="#"><i data-lucide="instagram"></i> Instagram</a></li>
                          <li><a href="#"><i data-lucide="twitter"></i> X (Twitter)</a></li>
                          <li><a href="#"><i data-lucide="github"></i> GitHub</a></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
              <p class="texto-post"><?= htmlspecialchars($p['texto']) ?></p>
            </div>
            <?php if ($p['foto']): ?>
              <div class="post-foto">
                <img src="uploads/<?= $p['foto'] ?>"
                  alt="postagem"
                  class="img-postagem"
                  id="postagem-img-<?= $p['idpostagem'] ?>">
              </div>
            <?php endif; ?>

          </div>
        </div>
      <?php endforeach; ?>

      <!-- Modal do usuário deste post -->
      <div id="modalPerfil<?= $p['idusuario'] ?>" class="modal-perfil">
        <div class="modal-conteudo">
          <span class="fechar-modal" onclick="fecharModalPerfil(<?= $p['idusuario'] ?>)">&times;</span>

          <div class="modal-foto-container">
            <img src="uploads/<?= $p['imagem'] ?>" class="modal-foto-usuario">
          </div>

          <div class="modal-info">
            <h2><?= htmlspecialchars($p['nome']) ?></h2>
            <p><strong>Email:</strong> <?= htmlspecialchars($p['email']) ?></p>
            <p><strong>Especialização:</strong> <?= mostrarEspecializacao($p['especializacao']) ?></p>

            <div class="usuario-acoes">
              <?php
              require_once "src/UsuarioDAO.php";
              $jaSegue = UsuarioDAO::jaSegue($_SESSION['idusuario'], $p['idusuario']);
              if ($jaSegue) {
                echo '<button class="btn-adicionar" disabled>Seguindo</button>';
              } else {
                echo '<a href="seguir.php?idseguido=' . $p['idusuario'] . '" class="btn-adicionar">Adicionar</a>';
              }
              ?>
            </div>

            <a href="perfil.php?id=<?= $p['idusuario'] ?>" class="modal-vermais">Ver mais</a>
          </div>
        </div>
      </div>
    <?php else: ?>
      <p class="text-null">Nenhuma postagem encontrada</p>
    <?php endif; ?>


    <div id="modalImagem" class="modal-imagem">
      <span class="fechar-modal">&times;</span>
      <img class="modal-imagem-conteudo" id="imagemAmpliada">
    </div>

    <script>
      document.addEventListener("DOMContentLoaded", () => {

        // Quando clicar em qualquer imagem de post, abre o modal
        document.querySelectorAll("[id^='postagem-img-']").forEach(img => {
          img.addEventListener("click", () => {
            const modal = document.getElementById("modalImagem");
            const modalImg = document.getElementById("imagemAmpliada");
            modal.style.display = "flex";
            modalImg.src = img.src;
            document.body.style.overflow = "hidden"; // bloqueia rolagem do fundo
          });
        });

        // Fecha o modal ao clicar no X
        document.querySelector(".fechar-modal").onclick = function() {
          document.getElementById("modalImagem").style.display = "none";
          document.body.style.overflow = "auto";
        }

        // Fecha o modal ao clicar fora da imagem
        document.getElementById("modalImagem").onclick = function(e) {
          if (e.target.id === "modalImagem") {
            e.target.style.display = "none";
            document.body.style.overflow = "auto";
          }
        }

      });
    </script>







  </main>



<?php include("incs/footer.php"); ?>