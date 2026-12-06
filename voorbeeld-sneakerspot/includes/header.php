<?php
// Challenge 4.4: het aantal producten in de winkelwagen.
// Nu nog een vast getal. Zet het op 0 en het bolletje verdwijnt.
$inWinkelwagen = 3;
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <!-- Challenge 5.3: nodig om goed te werken op een telefoon -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SneakerSpot</title>
    <!-- Challenge 3.2: lettertypes van Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bungee&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Challenge 4.3: lopende bannertekst -->
<div class="banner">
    <p>🚚 Gratis verzending vanaf &euro; 50 · ⭐ Nieuwe collectie binnen · 🎁 Code CSS10 = 10% korting</p>
</div>

<div id="container">
    <div id="header">
        <!-- Challenge 3.3: tekst met een (bewegende) gradient -->
        <h1><a href="index.php" class="gradient-tekst">SneakerSpot</a></h1>

        <!-- Challenge 5.4: hamburgermenu met een verstopt vinkje -->
        <input type="checkbox" id="menu-knop">
        <label for="menu-knop" class="hamburger" title="Menu"></label>

        <ul id="menu">
            <li><a href="index.php">Producten</a></li>
            <li><a href="speeltuin.php">Speeltuin</a></li>
            <li><a href="spel.php">Spel</a></li>
            <!-- Challenge 4.4: wiebelende winkelwagen -->
            <li class="winkelwagen">
                <a href="#" title="Winkelwagen">🛒
                    <?php if ($inWinkelwagen > 0) { ?>
                        <span class="aantal"><?php echo $inWinkelwagen; ?></span>
                    <?php } ?>
                </a>
            </li>
        </ul>
    </div> <!-- einde header -->

    <div id="content">
