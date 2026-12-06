<?php
include "includes/db.php";
// Drie producten voor de flipkaarten
$producten = $pdo->query("SELECT * FROM producten LIMIT 3")->fetchAll();
?>
<?php include "includes/header.php"; ?>

<h2>Speeltuin</h2>
<p>Op deze pagina staan de effecten die niet in de gewone webshop passen.</p>

<!-- ================================================= -->
<!-- Challenge 2.3 – Vier knoppen met karakter         -->
<!-- ================================================= -->
<h3>Knoppen met karakter</h3>
<div class="knoppen-rij">
    <a href="#" class="knop knop-duw">Duwknop</a>
    <a href="#" class="knop knop-vul">Vulknop</a>
    <a href="#" class="knop knop-pijl">Pijlknop <span>→</span></a>
    <a href="#" class="knop knop-gloei">Gloeiknop</a>
</div>

<!-- ================================================= -->
<!-- Challenge 2.5 – Draai de kaart om                 -->
<!-- ================================================= -->
<h3>Flipkaarten</h3>
<p>Ga met je muis over een kaart.</p>
<div class="flip-rij">
    <?php foreach ($producten as $product) { ?>
        <div class="flip">
            <div class="flip-binnen">
                <div class="voorkant">
                    <img src="images/<?php echo $product['afbeelding']; ?>" alt="<?php echo $product['naam']; ?>">
                    <h3><?php echo $product['naam']; ?></h3>
                </div>
                <div class="achterkant">
                    <h3><?php echo $product['naam']; ?></h3>
                    <p><?php echo $product['omschrijving']; ?></p>
                    <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
                    <a href="detail.php?id=<?php echo $product['id']; ?>" class="knop">Bekijk</a>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<!-- ================================================= -->
<!-- Challenge 3.5 – Glas-effect                       -->
<!-- ================================================= -->
<h3>Glas-effect</h3>
<div class="glas-vak">
    <!-- Twee gekleurde bollen achter het glas, zodat je de blur ziet -->
    <div class="bol bol-1"></div>
    <div class="bol bol-2"></div>

    <div class="glas-kaart">
        <h3>Winteractie</h3>
        <p>Alle Lifestyle-sneakers 15% korting.</p>
    </div>
    <div class="glas-kaart">
        <h3>Gratis retour</h3>
        <p>Past hij niet? Binnen 30 dagen gratis terugsturen.</p>
    </div>
</div>

<!-- ================================================= -->
<!-- Challenge 1.4 – Speedrun                          -->
<!-- ================================================= -->
<h3>Speedrun-kaart</h3>
<p>De uitwerking van challenge 1.4 staat in een los bestand: <a href="speedrun.html">speedrun.html</a>.</p>

<?php include "includes/footer.php"; ?>
