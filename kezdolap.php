<?php
session_start();
if (!isset($_SESSION['user_szerepkor'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paprika Pizza</title>
    <link rel="icon" type="image/x-icon" href="pizza_logo.png">

    <link rel="stylesheet" href="kezdolap.css">
</head>
<body>
    <header>
        <div class="logo">
            <!-- Ide jön majd a logo -->
            <!-- TODO: Töltsd fel a logó képét pizza_logo.jpg néven. -->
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

    <section class="hero">
        <div class="hero-text">
            <span class="hero-badge">FRISS SZÁLLÍTÁS &nbsp; 30 perc alatt</span>
            <h1>Igazi olasz ízek, hazai alapanyagokból.</h1>
            <p>Kézzel nyújtott tészták, füstölt sajtok és friss zöldségek. Minden pizzánk a konyhánkban készül, a hagyományos olasz receptek szerint.</p>
            <a href="etlap.php" style="background: #e67e22; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">Étlap megtekintése</a>
        </div>
        <div class="hero-image">
            <img src="nagypizza.png" alt="Pizza">
        </div>
    </section>

    <!-- Kiemelt -->
    <section class="features">
        <div class="feature-box">
            <h3>Gyors szállítás</h3>
            <p>Az ország egész területére szállítunk, 30 perc alatt.</p>
        </div>
        <div class="feature-box">
            <h3>Minőségi alapanyagok</h3>
            <p>Csak a legjobb, hazai beszállítóktól származó zöldségeket használjuk.</p>
        </div>
        <div class="feature-box">
            <h3>Házias hangulat</h3>
            <p>Olyan ételeket, amelyeket szeretettel készítünk, és örömmel fogyasztunk.</p>
            <a href="etlap.php" style="background: #e67e22; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: block; width: fit-content; margin-left: auto;">Teljes étlap megtekintése</a>
        </div>
    </section>

    <!-- Nepszeru pizzak resz -->
    <section class="menu-section">
        <h2>Népszerű pizzáink</h2>
        <p>Próbáld ki legújabb kreációnkat!</p>
        
        <div class="pizza-grid">
            <div class="pizza-card">
                <!-- TODO: Töltsd fel a Margherita pizzához tartozó képet. -->
                <img src="141f2ed8-597a-47e0-8365-ca0a81fb0192.png" alt="Margherita">
                <div class="pizza-info">
                    <h3>Margherita <span>2 490 Ft</span></h3>
                    <p>San Marzano paradicsom, mozzarella di bufala, friss bazsalikom.</p>
                </div>
            </div>
            <div class="pizza-card">
                <!-- TODO: Töltsd fel a Quattro Formaggi pizzához tartozó képet. -->
                <img src="fuevlm.png" alt="Quattro Formaggi">
                <div class="pizza-info">
                    <h3>Quattro Formaggi <span>3 290 Ft</span></h3>
                    <p>Mozzarella, parmezán, gorgonzola és ricotta sajtok.</p>
                </div>
            </div>
            <div class="pizza-card">
                <!-- TODO: Töltsd fel a Prosciutto e Funghi pizzához tartozó képet. -->
                <img src="prprppp_pizza.png" alt="Prosciutto e Funghi">
                <div class="pizza-info">
                    <h3>Prosciutto e Funghi <span>3 490 Ft</span></h3>
                    <p>Sonka, gomba, mozzarella és rukkola saláta.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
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