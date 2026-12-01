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
    <link rel="stylesheet" href="etlap.css">
    <script src="etlap.js" defer></script>
</head>
<body>

<header>
    <div class="logo">
        <a href="kezdolap.php">
            <img src="pizza_logo.png" alt="Paprika Pizza Logo" height="30">
        </a>
    </div>

    <nav class="nav-links">
        <a href="etlap.php">Étlap</a>
        <a href="megrendeles.php">Rendelés</a>
        <a href="kapcsolat.php">Kapcsolat</a>
        <a href="megrendeles.php">Kosár (0)</a>
        <a href="kijelentkezes.php">Kijelentkezés</a>
    </nav>
</header>

<main class="menu-container">
    <section class="intro">
        <h1>Kézműves Étlapunk</h1>
        <p>Minden ételünk válogatott, prémium alapanyagokból készül, hagyományos receptek alapján.</p>

        <div class="categories" role="group" aria-label="Ételkategóriák">
            <button
                type="button"
                class="selected"
                data-category="pizzak"
                aria-controls="menu-items"
                aria-pressed="true"
            >Pizzák</button>
            <button
                type="button"
                data-category="italok"
                aria-controls="menu-items"
                aria-pressed="false"
            >Italok</button>
        </div>
    </section>

    <section class="menu-grid" id="menu-items" aria-live="polite">
        <article class="menu-card">
            <img src="141f2ed8-597a-47e0-8365-ca0a81fb0192.png" alt="Margherita Classica">
            <div class="menu-content">
                <div class="menu-title">
                    <h2>Margherita Classica</h2>
                    <strong>2 490 Ft</strong>
                </div>
                <p>San Marzano paradicsom, mozzarella di bufala, bazsalikom, extra szűz olívaolaj.</p>
            </div>
        </article>

        <article class="menu-card">
            <img src="fuevlm.png" alt="Quattro Formaggi">
            <div class="menu-content">
                <div class="menu-title">
                    <h2>Quattro Formaggi</h2>
                    <strong>3 290 Ft</strong>
                </div>
                <p>Füstölt mozzarella, krémes gorgonzola, lágy ricotta és friss parmezán.</p>
            </div>
        </article>

        <article class="menu-card">
            <img src="prprppp_pizza.png" alt="Prosciutto di Parma">
            <div class="menu-content">
                <div class="menu-title">
                    <h2>Prosciutto di Parma</h2>
                    <strong>3 690 Ft</strong>
                </div>
                <p>Érlelt pármai sonka, rukkola, parmezán forgácsok, mozzarella, paradicsomszósz.</p>
            </div>
        </article>

        <article class="menu-card">
            <img src="fuefasz_pizza.png" alt="Diavola">
            <div class="menu-content">
                <div class="menu-title">
                    <h2>Diavola</h2>
                    <strong>3 190 Ft</strong>
                </div>
                <p>Csípős olasz szalámi, chili pehely, mozzarella, paradicsomszósz.</p>
            </div>
        </article>

        <article class="menu-card">
            <img src="nagypizza.png" alt="Tartufо e Funghi">
            <div class="menu-content">
                <div class="menu-title">
                    <h2>Tartufo e Funghi</h2>
                    <strong>3 890 Ft</strong>
                </div>
                <p>Szarvasgomba krém, erdei gombák, mozzarella, friss petrezselyem.</p>
            </div>
        </article>

        <article class="menu-card">
            <img src="pizza.png" alt="Vegetariana">
            <div class="menu-content">
                <div class="menu-title">
                    <h2>Vegetariana</h2>
                    <strong>2 990 Ft</strong>
                </div>
                <p>Grillezett cukkini, padlizsán, kaliforniai paprika, fekete olívabogyó, mozzarella.</p>
            </div>
        </article>
    </section>
</main>

<footer>
    <div>
        <h2>🍴 Forno & Co.</h2>
        <p>A város legjobb pizzériája. Minden nap frissen készítve, szeretettel.</p>
    </div>

    <div>
        <h3>OLDALAK</h3>
        <a href="etlap.php">Étlap</a>
        <a href="megrendeles.php">Rendelés</a>
        <a href="kapcsolat.php">Kapcsolat</a>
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