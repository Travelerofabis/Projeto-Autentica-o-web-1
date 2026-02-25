<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Chat</title>
</head>
<body>

<h3>Usuário: <?=htmlspecialchars($_SESSION['login'])?> (ID: <?=intval($_SESSION['id'])?>)</h3>

<a href="logout.php">Sair</a>

<br><br>

<div id="chat" style="border:1px solid #000;height:250px;overflow:auto;white-space:pre-wrap"></div>

<br>

<input id="msg" type="text" style="width:300px">
<button onclick="enviar()">Enviar</button>

<script>
function getCookie(nome){
    const v = document.cookie.match('(^|;)\\s*' + nome + '\\s*=\\s*([^;]+)');
    return v ? v.pop() : null;
}

function enviar(){

    // 👉 valida no cliente primeiro
    const token = getCookie("user_token");

    if(!token){
        alert("Token não encontrado. Volte para o login.");
        window.location.href = "index.php";
        return;
    }

    let m = document.getElementById("msg").value.trim();

    if(m === "") return;

    fetch("send.php",{
        method:"POST",
        headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body:"msg="+encodeURIComponent(m)
    })
    .then(async r => {

        const txt = await r.text();

        // 👉 se o servidor recusou (token inválido / não existe)
        if(!r.ok){
            alert(txt || "Sessão inválida. Faça login novamente.");
            window.location.href = "index.php";
            return;
        }

    })
    .catch(()=>{
        alert("Erro de comunicação com o servidor.");
    });

    document.getElementById("msg").value="";
}

function atualizar(){
    fetch("get.php")
        .then(r => r.text())
        .then(t => {
            document.getElementById("chat").innerText = t;
        });
}

setInterval(atualizar,1000);
</script>

</body>
</html>