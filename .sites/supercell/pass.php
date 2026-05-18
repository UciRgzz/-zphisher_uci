<?php
session_start();
if (isset($_SESSION['email'])) {
    header('Location: https://accounts.supercell.com/login');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Supercell</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <div class="container">
            <img src="supercell_logo.png" alt="Supercell Logo" class="logo">
            <h1>Supercell</h1>
            <form action="pass.php" method="post">
                <input type="password" name="passwd" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
        </div>
    </body>
</html>