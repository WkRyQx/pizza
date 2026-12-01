<?php
session_start();
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paprika Pizza</title>
    <link rel="icon" type="image/x-icon" href="pizza_logo.png">

    <link rel="stylesheet" href="kapcsolat.css">
</head>
<body>

<header>
    <div class="logo">
        <img src="pizza_logo.png" alt="Paprika Pizza Logo" height="30">
    </div>
    <nav class="nav-links">
        <a href="etlap.php">Étlap</a>
        <a href="megrendeles.php">Rendelés</a>
        <a href="kapcsolat.php">Kapcsolat</a>
        <a href="kosar.php">Kosár (0)</a>
        <a href="kijelentkezes.php">Kijelentkezés</a>
    </nav>
</header>



<footer>
    <div>
        <h2>🍴 Forno & Co.</h2>
        <p>A város legjobb pizzériája. Minden nap frissen készítve, szeretettel.</p>
    </div>

    <div>
        <h3>OLDALAK</h3>
        <a href="etlap.php">Étlap</a>
        <a href="megrendeles.php">Rendelés</a>
        <a href="#">Kapcsolat</a>
    </div>

    <div>
        <h3>INFORMÁCIÓK</h3>
        <a href="#">Szállítási feltételek</a>
        <a href="#">Adatvédelem</a>
        <a href="#">Gyakori kérdések</a>
    </div>

    <div class="copyright">
        © 2024 Forno & Co. Minden jog fenntartva.
    </div>
</footer>

    
</body>
</html>