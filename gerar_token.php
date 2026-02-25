<?php
session_start();

$usuariosFile = "login.txt";
$tokensFile   = "tokens.txt";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    form();
    exit;
}

$login = trim($_POST['login'] ?? '');
$senha = trim($_POST['senha'] ?? '');

if ($login === '' || $senha === '') {
    exit("Dados inválidos.");
}

if (!file_exists($usuariosFile)) {
    exit("Arquivo de usuários não encontrado.");
}

/* --------------------------
   valida credenciais
--------------------------- */

$usuarios = file($usuariosFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$usuarioValido = false;

foreach ($usuarios as $linha) {

    $p = explode("|", $linha);
    if (count($p) !== 3) continue;

    [$id, $l, $hash] = $p;

    if ($l === $login && password_verify($senha, $hash)) {
        $usuarioValido = true;
        break;
    }
}

if (!$usuarioValido) {
    exit("Login ou senha incorretos.");
}

/* --------------------------
   se já existir token neste PC
   não gera outro
--------------------------- */

$token = $_COOKIE['pc_token'] ?? '';

if ($token !== '') {

    if (tokenPertenceAoUsuario($login, $token, $tokensFile)) {
        echo "Este computador já possui token válido para este usuário.";
        exit;
    }

    exit("Este computador já possui um token, mas ele não pertence a este usuário.");
}

/* --------------------------
   gera token novo
--------------------------- */

$token = bin2hex(random_bytes(32));

setcookie(
    "pc_token",
    $token,
    time() + 60 * 60 * 24 * 365,
    "/"
);

registrarToken($login, $token, $tokensFile);

echo "Token gerado com sucesso para este computador.";





/* ============================== */

function registrarToken($login, $token, $arquivo)
{
    if (!file_exists($arquivo)) {
        file_put_contents($arquivo, '');
    }

    $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($linhas as $l) {

        [$u, $t] = explode("|", $l, 2);

        if ($u === $login && $t === $token) {
            return;
        }
    }

    file_put_contents(
        $arquivo,
        $login . "|" . $token . PHP_EOL,
        FILE_APPEND
    );
}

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

function form()
{
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Gerar token do computador</title>
</head>
<body>

<h3>Autorizar este computador</h3>

<form method="post">
Login:<br>
<input name="login" required><br><br>

Senha:<br>
<input type="password" name="senha" required><br><br>

<button type="submit">Gerar token</button>
</form>

</body>
</html>
<?php
}