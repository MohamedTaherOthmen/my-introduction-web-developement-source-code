<?php
    $host = 'localhost';
    $dbname = 'system_authentification_user';
    $user = 'root';
    $pass = '486205';
    $charset = 'utf-8';

    $options = [
        PDO::ATTR_ERRMODE               => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE    => PDO::FETCH_ASSOC  
    ];
    
    try{
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=$charset", $user, $pass, $option); 
    }catch(PDOException $error){
        throw new PDOException($error->getMessage(), (int)$error->getCode());
    }
?>