<?php include "includes/header.php"; ?>

<h2>Spelletjes</h2>
<p>Drie spelletjes van alleen HTML en CSS. Geen JavaScript!</p>

<!-- ================================================= -->
<!-- Challenge 7.1 – Kraskaart met kortingscode        -->
<!-- ================================================= -->
<h3>🎟️ Kraskaart</h3>
<p>Ga met je muis over de kraskaart. Als hij helemaal weg is, blijft hij weg.</p>

<div class="kraskaart">
    <p class="code">🎉 CSS10 = 10% korting!</p>
    <div class="kraslaag">Kras hier met je muis</div>
</div>

<!-- ================================================= -->
<!-- Challenge 7.2 – Vang de sneaker                   -->
<!-- ================================================= -->
<h3>👟 Vang de sneaker</h3>
<p>Klik op de sneaker. Kies eerst hoe moeilijk het moet zijn.</p>

<div class="vangspel">
    <!-- De radiobuttons zijn verstopt, je klikt op de labels -->
    <input type="radio" name="niveau" id="makkelijk" checked>
    <label for="makkelijk">Makkelijk</label>
    <input type="radio" name="niveau" id="normaal">
    <label for="normaal">Normaal</label>
    <input type="radio" name="niveau" id="moeilijk">
    <label for="moeilijk">Moeilijk</label>

    <div class="speelveld">
        <a href="#gewonnen" class="vangmij">👟</a>
    </div>
</div>

<!-- Alleen zichtbaar als #gewonnen in de adresbalk staat (:target) -->
<div id="gewonnen">
    <div class="gewonnen-kaart">
        <p class="groot-icoon">🏆</p>
        <h2>Gevangen!</h2>
        <p>Je krijgt gratis verzending op je volgende bestelling.</p>
        <a href="#" class="knop">Nog een keer</a>
    </div>
</div>

<!-- ================================================= -->
<!-- Challenge 7.3 – Lichtschakelaar-puzzel            -->
<!-- ================================================= -->
<h3>💡 Zet alle lampjes aan</h3>

<div class="puzzel">
    <input type="checkbox" id="l1"><label for="l1"></label>
    <input type="checkbox" id="l2"><label for="l2"></label>
    <input type="checkbox" id="l3"><label for="l3"></label>
    <input type="checkbox" id="l4"><label for="l4"></label>
    <input type="checkbox" id="l5"><label for="l5"></label>
    <input type="checkbox" id="l6"><label for="l6"></label>
    <input type="checkbox" id="l7"><label for="l7"></label>
    <input type="checkbox" id="l8"><label for="l8"></label>
    <input type="checkbox" id="l9"><label for="l9"></label>

    <!-- De score en de melding staan NA de checkboxen, anders werken counter en ~ niet -->
    <p class="score"></p>
    <p class="gewonnen">💡 Alle lampjes aan! Code: LICHT15</p>
</div>

<?php include "includes/footer.php"; ?>
