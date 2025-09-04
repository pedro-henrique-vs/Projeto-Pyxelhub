<?php
    session_start(); //inicia a sessão 
    include_once("php_conection/connect.php"); // inclue o arquivo de conexão com o banco
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>Login ou cadastro</title>
</head>
<body>
    <section class="form_login">
        <div class="form_login_input">
            <form action="php_proc/proc_login.php" method="POST">
                <input type="email" placeholder="Email" required name="email">
                <br>
                <input type="password" placeholder="Senha" required name="password">
                <br>
                <input type="submit" value="Entrar">
                <br>
                <a href="cadastro.php"><input type="button" value="Cadastre-se"></a>
            </form>
        </div>
    </section>
</body>
</html>