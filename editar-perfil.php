<?php
session_start();
require_once "src/UsuarioDAO.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $dados = [
        'idusuario' => $_SESSION['idusuario'], // Usa o id do usuário logado
        'email' => $_POST['email'] ?? '',
        'nome' => $_POST['nome'] ?? '',
        'idade' => $_POST['idade'] ?? '',
        'situacao' => $_POST['situacao'] ?? '',
        'especializacao' => $_POST['especializacao'] ?? '',
        'imagem' => ''
    ];

    // Upload da imagem (opcional)
    if (!empty($_FILES['imagem']['name'])) {
        $extensao = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $nomeArquivo = uniqid('user_') . '.' . $extensao;
        $caminho = 'uploads/' . $nomeArquivo;

        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho)) {
            $dados['imagem'] = $nomeArquivo;
        }
    }

    // Chama a função de atualização no DAO
    if (UsuarioDAO::editarUsuario($dados)) {
        header('Location: perfil.php?edit=success');
        exit;
    } else {
        header('Location: perfil.php?edit=error');
        exit;
    }
}
?>
