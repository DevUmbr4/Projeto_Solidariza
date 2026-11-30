<?php
    $host = 'localhost';
    $usuario = 'root';
    $senha = '';
    $banco = 'solidariza';
    $charset = 'utf8';
 
    $dns = 'mysql:host=$host;dbname=$banco;charset=$charset';
    $opcoes = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
 
    try{
        $pdo = new PDO($dns, $usuario, $senha, $opcoes);
    }catch(PDOException $erro){
        error_log($erro->getMessage());
        die('Erro na conexão com o banco de dados.');
    }
 
    ?>