<?php
    session_start();

    include_once("../php_conection/connect.php");

    $email = filter_input(input_post, 'email', filter_sanitize_email);
    $password = (filter_input(input_post, 'password', filter_sanitize_string));

    
?>