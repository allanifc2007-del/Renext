<?php
include "incs/valida-sessao.php";
require_once "src/UsuarioDAO.php";
$usuario = UsuarioDAO::buscarUsuarioPorIdPerfil($_SESSION['idusuario']);
$qtdSeguidores = UsuarioDAO::buscarQuantidadeSeguidores($_SESSION['idusuario']);

require_once "src/PostagensDAO.php";


function mostrarEspecializacao($especializacao)
{
  return !empty($especializacao) ? htmlspecialchars($especializacao) : "Cliente";
}

function mostrarEspecializacaoPerfil($especializacao)
{
  if (!empty($especializacao)) {
    return '<strong>' . htmlspecialchars($especializacao) . '</strong>';
  } else {
    return '<strong style="display:none;"></strong>';
  }
}


$idLogado = $_SESSION['idusuario'];

$postagens = PostagensDAO::listarPostagensDoUsuario($idLogado);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>Perfil</title>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="assets/script.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="stylesheet" href="assets/style.css" />
  <link rel="stylesheet" href="assets/perfil.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
  <nav class="navegationbar">
    <div class="navegationbar-brand">
      <a href="home.php">
        <img src="uploads/logo.png">
      </a>
    </div>

    <ul class="navegationbar-nav">
      <li><a href="home.php">Início</a></li>
      <li><a href="seguir-usuarios.php">Usuários</i></a></li>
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

  <main>
    <div class="decor-bg">
      <div class="circle circle-1"></div>
      <div class="circle circle-2"></div>
      <div class="dot dot-1"></div>
      <div class="dot dot-2"></div>
    </div>

    <section class="profile-card">
      <div class="profile-image">
        <img src="uploads/<?= $usuario["imagem"] ?>" alt="Foto do Usuário">
      </div>

      <div class="profile-info">
        <div class="profile-header">
          <h2><?= htmlspecialchars($usuario["nome"]) ?></h2>
          <div class="botoes-header">
            <button class="abrirModal" onclick="abrirModalPerfil()">
              <i data-lucide="settings"></i>
            </button>
            <button class="abrirModal" onclick="abrirModalNovaPostagem()">
              <i data-lucide="circle-fading-plus"></i>
            </button>
          </div>
        </div>

        <div class="profile-details">
          <div class="info-item">
            <span class="icon"><i data-lucide="mail"></i></span>
            <strong><?= htmlspecialchars($usuario["email"]) ?></strong>
          </div>

          <div class="info-item">
            <span class="icon"><i data-lucide="cake"></i></span>
            <strong><?= htmlspecialchars($usuario["idade"]) ?> anos</strong>
          </div>

          <div class="info-item">
            <span class="icon"><i data-lucide="user-check"></i></span>
            <a href="#" onclick="abrirModalSeguindo()" class="seguindo-link">
              <strong>Seguindo: <?= $usuario["seguindo"] ?></strong>
            </a>
          </div>

          <div class="info-item">
            <span class="icon"><i data-lucide="user-star"></i></span>
            <a href="#" onclick="abrirModalSeguidores()" class="seguindo-link">
              <strong>Seguidores: <?= $qtdSeguidores ?></strong>
            </a>
          </div>

          <div class="info-item">
            <span class="icon"><i data-lucide="graduation-cap"></i></span>
            <strong><?= mostrarEspecializacaoPerfil($usuario['especializacao']) ?></strong>
          </div>

          <div class="info-item">
            <span class="icon"><i data-lucide="pin"></i></span>
            <strong><?= htmlspecialchars($usuario["nomesituacao"]) ?></strong>
          </div>
        </div>
      </div>
    </section>


    <div class="feed-container my-5">


      <?php if ($postagens): ?>
        <?php foreach ($postagens as $usuario): ?>
          <div class="card-postagem mb-4 shadow-sm">
            <div class="card-content">

              <div class="post-info">
                <div class="autor">

                  <img src="uploads/<?= $usuario["imagem"] ?>" alt="Perfil" class="usuario-foto">


                  <div class="autor-detalhes">
                    <div class="autor-linha">
                      <div class="autor-info-esquerda">
                        <strong><?= htmlspecialchars($usuario['nome']) ?></strong><br>
                        <small><?= date("d/m/Y H:i", strtotime($usuario['criado_em'])) ?></small><br>
                        <small><?= mostrarEspecializacao($usuario['especializacao']) ?></small>
                      </div>

                      <div class="autor-info-direita">
                        <span class="badge badge-privacidade <?= $usuario['publico'] === 'público' ? 'publico' : 'privado' ?>">
                          <?= htmlspecialchars($usuario['publico']) ?>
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
                <p class="texto-post"><?= htmlspecialchars($usuario['texto']) ?></p>
              </div>
              <?php if ($usuario['foto']): ?>
                <div class="post-foto">
                  <img src="uploads/<?= $usuario['foto'] ?>" alt="postagem" class="img-postagem">
                </div>
              <?php endif; ?>
              <div class="acoes-postagem">
                <?php if ($usuario['idusuario'] == $_SESSION['idusuario']): ?>
                  <button class="btn-editar" onclick="abrirModalPostagem(<?= $usuario['idpostagem'] ?>)">
                    <i data-lucide="pencil"></i> Editar
                  </button>
                  <form action="excluir-postagem.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta postagem?')" style="display:inline;">
                    <input type="hidden" name="idpostagem" value="<?= $usuario['idpostagem'] ?>">
                    <button type="submit" class="btn-excluir"><i data-lucide="trash-2"></i> Excluir</button>
                  </form>
              </div>
            <?php endif; ?>
            </div>
          </div>



        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-null">Nenhuma postagem encontrada</p>
      <?php endif; ?>

    </div>


    <!-- MODAL DE NOVA POSTAGEM -->
    <div id="modalNovaPostagem" class="modal-perfil-post">
      <div class="modal-conteudo">
        <span class="fechar" onclick="fecharModalPostagem()">&times;</span>
        <h2>Nova Postagem</h2>

        <form action="cadastra-postagem.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="idpostagem" id="idpostagem">

          <label for="texto">Texto da postagem:</label>
          <textarea name="texto" id="texto" rows="4" placeholder="Digite o texto da postagem..."></textarea>

          <label for="publico">Visibilidade:</label>
          <select name="publico" id="publico">
            <option value="público">Público</option>
            <option value="privado">Privado</option>
          </select>

          <label for="foto">Alterar imagem:</label>
          <input type="file" name="foto" id="foto" accept="image/*">

          <button type="submit" class="btn-salvar">Salvar Alterações</button>
        </form>
      </div>
    </div>


    <!-- MODAL DE EDIÇÃO DE POSTAGEM -->
    <div id="modalPostagem" class="modal-perfil-post">
      <div class="modal-conteudo">
        <span class="fechar" onclick="fecharModalPostagem()">&times;</span>
        <h2>Editar Postagem</h2>

        <form action="editar-postagem.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="idpostagem" id="edit-idpostagem">
          <label for="edit-texto">Texto da postagem:</label>
          <textarea name="texto" id="edit-texto" rows="4"></textarea>
          <label for="edit-publico">Visibilidade:</label>
          <select name="publico" id="edit-publico">
            <option value="público">Público</option>
            <option value="privado">Privado</option>
          </select>
          <label for="edit-foto">Alterar imagem:</label>
          <input type="file" name="foto" id="edit-foto" accept="image/*">
          <button type="submit" class="btn-salvar">Salvar Alterações</button>
        </form>
      </div>
    </div>


    <!-- MODAL DE EDIÇÃO DE PERFIL -->
    <div id="modalPerfil" class="modal-perfil">
      <div class="modal-conteudo">
        <span class="fechar" onclick="fecharModalPerfil()">&times;</span>
        <h2>Editar Perfil</h2>

        <form action="editar-perfil.php" method="POST" enctype="multipart/form-data">
          <label for="nome">Nome:</label>
          <input type="text" name="nome" id="nome">

          <label class="form-label text-light">Idade</label>
          <input type="number" class="" name="idade" placeholder="Idade">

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

          <label for="email">Email:</label>
          <input type="email" name="email" id="email">

          <label class="form-label text-light">Especialização</label>
          <input type="text" id="especializacao" class="" name="especializacao"
            placeholder="Especialização" disabled>

          <label for="imagem">Foto de perfil:</label>
          <input type="file" name="imagem" id="imagem" accept="image/*">

          <button type="submit" class="btn-salvar">Salvar Alterações</button>
        </form>
        <form action="logout.php">
          <button type="submit" class="btn-excluir">Logout</button>
        </form>
      </div>
    </div>

    <!-- MODAL DE SEGUINDO -->
    <div id="modalSeguindo" class="modal-perfil-s">
      <div class="usuarios-container">
        <span class="fechar" onclick="fecharModalSeguindo()">&times;</span>
        <h3>voce está seguindo</h3>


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

          $usuarios = UsuarioDAO::buscarUsuariosSeguidos($_SESSION['idusuario'], $_GET['nome']);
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
    </div>


    <!-- MODAL DE SEGUIDORES -->
    <div id="modalSeguidores" class="modal-perfil-s">
      <div class="usuarios-container">
        <span class="fechar" onclick="fecharModalSeguidores()">&times;</span>
        <h3>seus seguidores</h3>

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

          $usuarios = UsuarioDAO::buscarUsuariosSeguidores($_SESSION['idusuario'], $_GET['nome']);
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
    </div>






    <script>

      // MODAL DE EDITAR PERFIL
      const modalPerfil = document.getElementById('modalPerfil');

      function abrirModalPerfil() {
        modalPerfil.style.display = 'flex';
      }

      function fecharModalPerfil() {
        modalPerfil.style.display = 'none';
      }


      // MODAL DE NOVA POSTAGEM

      const modalNovaPostagem = document.getElementById('modalNovaPostagem');

      function abrirModalNovaPostagem() {
        modalNovaPostagem.classList.add('ativo');
      }

      function fecharModalNovaPostagem() {
        modalNovaPostagem.classList.remove('ativo');
      }


      // MODAL DE EDITAR POSTAGEM

      const modalPostagem = document.getElementById('modalPostagem');

      function abrirModalPostagem(id, texto, publico) {
        modalPostagem.classList.add('ativo');

        // Preenche os campos corretos do modal de edição
        document.getElementById('edit-idpostagem').value = id;
        document.getElementById('edit-texto').value = texto;
        document.getElementById('edit-publico').value = publico;
      }

      function fecharModalPostagem() {
        modalPostagem.classList.remove('ativo');
      }


      // MODAL DE SEGUINDO

      const modalSeguindo = document.getElementById('modalSeguindo');

      function abrirModalSeguindo() {
        modalSeguindo.style.display = 'flex';
      }

      function fecharModalSeguindo() {
        modalSeguindo.style.display = 'none';
      }


      // MODAL DE SEGUIDORES

      const modalSeguidores = document.getElementById('modalSeguidores');

      function abrirModalSeguidores() {
        modalSeguidores.style.display = 'flex';
      }

      function fecharModalSeguidores() {
        modalSeguidores.style.display = 'none';
      }


      // FECHAR AO CLICAR FORA (UNIFICADO)

      window.addEventListener('click', function(event) {
        if (event.target === modalPerfil) fecharModalPerfil();
        if (event.target === modalSeguindo) fecharModalSeguindo();
        if (event.target === modalSeguidores) fecharModalSeguidores();
        if (event.target === modalPostagem) fecharModalPostagem();
        if (event.target === modalNovaPostagem) fecharModalNovaPostagem();
      });
    </script>












  </main>






  <?php
  include("incs/footer.php");
  ?>