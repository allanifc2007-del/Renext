<?php
session_start();
require_once "src/PostagensDAO.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = [
        'idpostagem' => $_POST['idpostagem'],
        'texto' => $_POST['texto'] ?? '',
        'publico' => $_POST['publico'] ?? '',
        'foto' => ''
    ];

    // Upload da imagem (opcional)
    if (!empty($_FILES['foto']['name'])) {
        $nomeArquivo = uniqid('img_') . '.' . pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $caminho = 'uploads/' . $nomeArquivo;
        move_uploaded_file($_FILES['foto']['tmp_name'], $caminho);
        $dados['foto'] = $nomeArquivo;
    }

    if (PostagensDAO::editarPostagem($dados)) {
        header('Location: perfil.php?edit=success');
    } else {
        header('Location: perfil.php?edit=error');
    }
}
?>
