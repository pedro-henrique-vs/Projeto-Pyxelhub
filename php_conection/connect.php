<?php
    $localServer = "localhost"; //indica qual o servidor o banco busca as informações
    $user = "root"; // busca a raiz do banco para achar o usuario
    $password = ""; // define a senha como vazia para facilitar a comparação
    $dataBaseName = "Cadastro_pyxelHub"; // aqui pega o nome do banco 

    //para criar a conexão

    $connect = mysqli_connect($localServer, $user, $password, $dataBaseName);// variavel responsavel pela conexão com o banco

?>