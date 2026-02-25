<?php
$host = "0.0.0.0";
$port = 80;

$sock = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);

if ($sock === false) {
    die("Erro ao criar socket\n");
}

if (!socket_bind($sock, $host, $port)) {
    die("Erro no bind\n");
}

socket_listen($sock);

echo "Servidor escutando na porta $port...\n";

while (true) {

    $client = socket_accept($sock);

    if ($client === false) {
        continue;
    }

    $data = socket_read($client, 2048);

    if ($data !== false) {
        echo "Mensagem recebida: " . trim($data) . PHP_EOL;
    }

    socket_close($client);
}