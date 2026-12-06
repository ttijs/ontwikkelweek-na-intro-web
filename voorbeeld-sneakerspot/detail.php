<?php
include "includes/db.php";

// Het juiste product ophalen met het id uit de adresbalk
$id = 0;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<?php include "includes/header.php"; ?>

<!-- Challenge 6.1: de pijl komt uit ::before -->
<a href="index.php" class="terug">Terug naar alle sneakers</a>

<?php if (!$product) { ?>

    <p class="melding">Dit product bestaat niet (meer). Kies een sneaker uit het overzicht.</p>

<?php } else { ?>

    <?php $procent = $product['beoordeling'] / 5 * 100; ?>

    <div class="detail <?php if ($product['voorraad'] == 0) { echo 'uitverkocht'; } ?>">
        <div class="foto">
            <img src="images/<?php echo $product['afbeelding']; ?>" alt="<?php echo $product['naam']; ?>">
        </div>

        <div class="info">
            <span class="categorie"><?php echo $product['categorie']; ?></span>
            <h2><?php echo $product['naam']; ?></h2>

            <div class="beoordeling">
                <div class="sterren">
                    <div class="sterren-vol" style="width: <?php echo $procent; ?>%;">★★★★★</div>
                    ★★★★★
                </div>
                (<?php echo number_format($product['beoordeling'], 1, ',', '.'); ?>)
            </div>

            <!-- Challenge 6.4: tooltip, de tekst staat in data-tip -->
            <p class="prijs" data-tip="Inclusief btw, gratis verzending vanaf € 50">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>

            <p><?php echo $product['omschrijving']; ?></p>

            <!-- Challenge 8.1 extra: geen bestelknop als het product uitverkocht is -->
            <?php if ($product['voorraad'] > 0) { ?>
                <p class="voorraad">✔ Op voorraad: nog <?php echo $product['voorraad']; ?> paar</p>
                <!-- Challenge 2.3: duwknop -->
                <a href="bestellen.php?id=<?php echo $product['id']; ?>" class="knop knop-duw">Bestellen</a>
            <?php } else { ?>
                <p class="helaas">Helaas, uitverkocht</p>
            <?php } ?>
        </div>
    </div>

<?php } ?>

<?php include "includes/footer.php"; ?>
