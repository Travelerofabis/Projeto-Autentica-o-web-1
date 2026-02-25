<?php
session_start();

$login = trim($_POST['login'] ?? '');
$senha = trim($_POST['senha'] ?? '');

if ($login === '' || $senha === '') {
    header("Location: index.php");
    exit;
}

$token = $_COOKIE['pc_token'] ?? '';

/*
  Se não existe token neste PC,
  não cria, não tenta registrar.
*/
if ($token === '') {
    header("Location: index.php");
    exit;
}

$usuariosFile = "login.txt";
$tokensFile   = "tokens.txt";

if (!file_exists($usuariosFile)) {
    header("Location: index.php");
    exit;
}

$usuarios = file($usuariosFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

foreach ($usuarios as $linha) {

    $p = explode("|", $linha);
    if (count($p) !== 3) continue;

    [$id, $l, $hash] = $p;

    if ($l === $login) {

        if (!password_verify($senha, $hash)) {
            header("Location: index.php");
            exit;
        }

        /*
          senha OK
          agora confere se o token pertence a esse usuário
        */
        if (!tokenPertenceAoUsuario($login, $token, $tokensFile)) {
            header("Location: index.php");
            exit;
        }

        $_SESSION['id']    = $id;
        $_SESSION['login'] = $login;

        header("Location: chat.php");
        exit;
    }
}

header("Location: index.php");
exit;



function tokenPertenceAoUsuario($login, $token, $arquivo)
{
    if (!file_exists($arquivo)) return false;

    $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($linhas as $l) {

        [$u, $t] = explode("|", $l, 2);

        if ($u === $login && $t === $token) {
            return true;
        }
    }

    return false;
}