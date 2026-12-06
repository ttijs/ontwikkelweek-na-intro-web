<?php
include "includes/db.php";

// Challenge 8.4: filter op categorie
if (isset($_GET['categorie'])) {
    // Alleen de producten uit deze categorie (met ? tegen SQL-injectie)
    $gekozen = $_GET['categorie'];
    $stmt = $pdo->prepare("SELECT * FROM producten WHERE categorie = ?");
    $stmt->execute([$gekozen]);
    $producten = $stmt->fetchAll();
} else {
    // Geen categorie gekozen: alles
    $gekozen = "";
    $producten = $pdo->query("SELECT * FROM producten")->fetchAll();
}

// Challenge 8.4 extra: de filterknoppen komen uit de database
$categorieen = $pdo->query("SELECT DISTINCT categorie FROM producten ORDER BY categorie")->fetchAll();
?>
<?php include "includes/header.php"; ?>

<h2>Onze sneakers</h2>

<!-- Challenge 8.4: filterknoppen, de gekozen knop krijgt class="actief" -->
<div class="filters">
    <a href="index.php" class="filter <?php if ($gekozen == "") { echo "actief"; } ?>">Alles</a>
    <?php foreach ($categorieen as $cat) { ?>
        <a href="index.php?categorie=<?php echo urlencode($cat['categorie']); ?>"
           class="filter <?php if ($gekozen == $cat['categorie']) { echo "actief"; } ?>">
            <?php echo htmlspecialchars($cat['categorie']); ?>
        </a>
    <?php } ?>
</div>

<?php if (count($producten) == 0) { ?>
    <p class="melding">Er zijn geen sneakers in deze categorie.</p>
<?php } ?>

<!-- Challenge 5.1: de kaarten staan in een grid -->
<div class="producten">
    <?php
    $teller = 0;
    foreach ($producten as $product) {
        $teller++;

        // Challenge 5.2: alleen het eerste product is uitgelicht (en alleen bij "Alles")
        $uitgelicht = ($teller == 1 && $gekozen == "");

        // Challenge 8.2: hoeveel dagen geleden is dit product toegevoegd?
        $dagen = (time() - strtotime($product['toegevoegd'])) / 86400;

        // Challenge 8.3: de beoordeling als percentage (3,5 sterren = 70%)
        $procent = $product['beoordeling'] / 5 * 100;
    ?>
        <!-- Challenge 8.1: class "uitverkocht" als de voorraad 0 is -->
        <div class="product <?php if ($uitgelicht) { echo 'uitgelicht'; } ?> <?php if ($product['voorraad'] == 0) { echo 'uitverkocht'; } ?>">

            <!-- Challenge 4.2, 5.2 en 8.2: badges linksboven -->
            <div class="badges">
                <?php if ($uitgelicht) { ?>
                    <span class="badge topper">⭐ Topper van de week</span>
                <?php } ?>
                <?php if ($product['sale'] == 1) { ?>
                    <span class="badge sale">Sale</span>
                <?php } ?>
                <?php if ($dagen < 14) { ?>
                    <span class="badge nieuw">Nieuw</span>
                <?php } ?>
            </div>

            <!-- Challenge 2.2: de foto in een eigen div, zodat hij kan inzoomen -->
            <div class="foto">
                <img src="images/<?php echo $product['afbeelding']; ?>" alt="<?php echo $product['naam']; ?>">
            </div>

            <h3><?php echo $product['naam']; ?></h3>

            <!-- Challenge 8.3: sterren-beoordeling -->
            <div class="beoordeling">
                <div class="sterren">
                    <div class="sterren-vol" style="width: <?php echo $procent; ?>%;">★★★★★</div>
                    ★★★★★
                </div>
                (<?php echo number_format($product['beoordeling'], 1, ',', '.'); ?>)
            </div>

            <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>

            <!-- Challenge 2.3: pijlknop -->
            <a href="detail.php?id=<?php echo $product['id']; ?>" class="knop knop-pijl">Bekijk <span>→</span></a>
        </div>
    <?php } ?>
</div>

<?php include "includes/footer.php"; ?>
