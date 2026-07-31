<?php
//Verifica se o formulario foi enviado usando o metodo "post".
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    //Cria a variavel para guardar o que vem do input "usuario"  html
    $usuario = $_POST['username'];
    // Cria a variavel para guardar o que vem do input "password" no html
    $senha = $_POST ['password'];

    //com as variaveis preenchidas, agora processamos os dados.
    if ($usuario == "16355208941" && $senha == "1234") {
        echo "login realizado com sucesso!";
    } else {
        echo "Usuario ou senha incorreto!;
    }
    }
?>