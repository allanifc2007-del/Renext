<?php
require_once "src/PostagensDAO.php";

// Função que exibe "Cliente" se a especialização for nula ou vazia
function mostrarEspecializacao($especializacao)
{
  return !empty($especializacao) ? htmlspecialchars($especializacao) : "Cliente";
}
// Verifica se há filtro de postagens
$filtro = isset($_GET['filtro']) ? $_GET['filtro'] : 'todos';

$postagens = PostagensDAO::listarTodasPublicas();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="assets/script.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="stylesheet" href="assets/style.css" />
  <link rel="stylesheet" href="assets/index.css" />
  <title>Página Inicial</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>


  <div class="body-navbar">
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
  </div>

  <?php include("incs/sidebar.php"); ?>

  <main class="main-content">

    <!-- Elementos decorativos de fundo -->
    <div class="decor-bg">
      <div class="circle circle-1"></div>
      <div class="circle circle-2"></div>
      <div class="dot dot-1"></div>
      <div class="dot dot-2"></div>
    </div>

    <!-- Section 1 - Boas-vindas -->
    <section class="section section-hero">
      <div class="section-content">
        <div class="section-titulo">
          <img src="uploads/RENEXT.png" alt="Logo Renext">
          <h1>BEM-VINDO</h1>
          <h2 class="slogan">Conectando Interesses para voce! </h2>
          <div class="section-text">
            <a href="home.php"><button class="btn-primary">Explorar Agora</button></a>
          </div>
        </div>


        <div class="section-image">
          <img src="uploads/imagem1.png" alt="Boas-vindas Renext">
        </div>
      </div>
    </section>




    <section class="section section-alt">
      <div class="decor-bg">
        <div class="circle circle-1"></div>
        <div class="circle circle-2"></div>
        <div class="dot dot-1"></div>
        <div class="dot dot-2"></div>
      </div>

      <div class="section-content">
        <div class="section-image">
          <img src="uploads/imagem2.png" alt="Imagem de interação">
        </div>
        <div class="section-text">
          <h2>Conecte-se com outros usuários</h2>
          <p>Descubra pessoas com os mesmos interesses e compartilhe suas ideias.</p>
          <a href="seguir-usuarios.php"><button class="btn-primary">Ver Usuários</button></a>
        </div>
      </div>
    </section>


    <!-- Section 3 -->
    <section class="section">

      <div class="decor-bg">
        <div class="circle circle-1"></div>
        <div class="circle circle-2"></div>
        <div class="dot dot-1"></div>
        <div class="dot dot-2"></div>
      </div>
      <div class="section-content">

        <div class="section-text">
          <h2>Explore a comunidade</h2>
          <p>Veja o que outros criadores estão produzindo, inspire-se e participe de uma rede viva e colaborativa.</p>

          <a href="home.php"><button class="btn-secondary">Ver Comunidade</button></a>
        </div>
        <div class="section-image">
          <img src="uploads/imagem3.png" alt="Publicações Renext">
        </div>
      </div>
    </section>

    <!-- Section 4 -->
    <section class="section section-alt">
      <div class="decor-bg">
        <div class="circle circle-1"></div>
        <div class="circle circle-2"></div>
        <div class="dot dot-1"></div>
        <div class="dot dot-2"></div>
      </div>

      <div class="section-content">
        <div class="section-image">
          <img src="uploads/imagem1.png" alt="Explorar comunidade">
        </div>

        <div class="section-text">
          <h2>Publique suas criações</h2>
          <p>Compartilhe seu talento e ganhe visibilidade! O sistema de postagens foi feito para que suas ideias brilhem.</p>
          <a href="form-cadastra-postagem.php"><button class="btn-primary">Criar Post</button></a>
        </div>
      </div>

      <!-- Botão Ver Destaques agora no final da section -->
      <div class="ver-destaques-container">
        <button id="btnVerDestaques">Ver Mais</button>
      </div>
    </section>



    <div id="postIndex" class="feed-container my-5">

      <h2 class="titulo">Destaques</h2>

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
                          <a href="seguir.php?idseguido=' . $p['idusuario'] . '" class="btn-follow"><i data-lucide="user-round-plus"></i></a>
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
                  <img src="uploads/<?= $p['foto'] ?>" alt="postagem" class="img-postagem">
                </div>
              <?php endif; ?>

            </div>
          </div>
        <?php endforeach; ?>

      <?php else: ?>
        <p class="text-null">Nenhuma postagem encontrada</p>
      <?php endif; ?>

      <div class="recolher-container" style="text-align: center; margin-top: 40px;">
        <button id="btnRecolherDestaques" class="btn-secondary">Recolher</button>
      </div>

    </div>

    <script>
      document.addEventListener("DOMContentLoaded", function() {
        const btnVer = document.getElementById("btnVerDestaques");
        const btnRecolher = document.getElementById("btnRecolherDestaques");
        const postIndex = document.getElementById("postIndex");

        // Esconde as postagens e o botão de recolher inicialmente
        postIndex.style.display = "none";
        postIndex.style.opacity = "0";
        postIndex.style.transition = "opacity 0.8s ease";
        btnRecolher.style.display = "none";

        // Mostrar postagens com fade-in
        btnVer.addEventListener("click", function() {
          btnVer.style.display = "none";
          postIndex.style.display = "block";

          setTimeout(() => {
            postIndex.style.opacity = "1";
            btnRecolher.style.display = "inline-block";
          }, 100);
        });

        // Ocultar postagens com fade-out
        btnRecolher.addEventListener("click", function() {
          postIndex.style.opacity = "0";
          btnRecolher.style.display = "none";

          setTimeout(() => {
            postIndex.style.display = "none";
            btnVer.style.display = "inline-block";
          }, 600); // tempo da transição
        });
      });

      // Gera pontos flutuantes aleatórios
      const container = document.getElementById('decor-bg');
      const numDots = 25; // quantidade de pontos
      for (let i = 0; i < numDots; i++) {
        const dot = document.createElement('div');
        dot.classList.add('dot');
        const size = Math.random() * 12 + 6; // tamanho entre 6px e 18px
        dot.style.width = `${size}px`;
        dot.style.height = `${size}px`;
        dot.style.top = `${Math.random() * 100}%`;
        dot.style.left = `${Math.random() * 100}%`;
        dot.style.animationDuration = `${5 + Math.random() * 10}s`;
        dot.style.background = Math.random() > 0.5 ? '#1b7aa8' : '#2c5f7a';

      }
    </script>

  </main>

  <?php
  include("incs/footer.php");
  ?>