<?php
    require 'db.php';
    session_start();

    if(!isset($_POST['email'], $_POST['password'])){
        exit('Please Fill all required Fileds of the Form !!');
    }

    $email = trim($_POST['email']); 
    $pass = $_POST['password'];

    $stmt = $pdo->prepare('SELECT id, name, password FROM users WHERE email = ?');
    // Controle de securiter 
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name']; 
        header('Location: navbar.php');
        exit;
    }else{
        header('Location: login.html');
        exit;
    }

?>