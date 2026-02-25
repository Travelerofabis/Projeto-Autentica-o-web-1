<?php
session_start();

if(!isset($_SESSION['login'])){
    http_response_code(401);
    echo "Sessão inválida. Volte ao login.";
    exit;
}

$token = $_COOKIE['user_token'] ?? '';

if($token === ''){
    http_response_code(403);
    echo "Token não encontrado. Volte ao login.";
    exit;
}

if(!tokenPertenceAoUsuario($_SESSION['login'],$token)){
    http_response_code(403);
    echo "Token inválido para este usuário. Volte ao login.";
    exit;
}

$msg = trim($_POST['msg'] ?? '');

if($msg == ''){
    exit;
}

$linha =
    date("H:i:s").
    " | ".
    $_SESSION['login'].
    " (".$_SESSION['id'].")".
    ": ".
    $msg.PHP_EOL;

file_put_contents("chat.txt",$linha,FILE_APPEND);


/* ---------------------- */

function tokenPertenceAoUsuario($login,$token){

    $arq = "tokens.txt";

    if(!file_exists($arq)) return false;

    $linhas = file($arq, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach($linhas as $l){

        [$u,$t] = explode("|",$l,2);

        if($u === $login && $t === $token){
            return true;
        }
    }

    return false;
}