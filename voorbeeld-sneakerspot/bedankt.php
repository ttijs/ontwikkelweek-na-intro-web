<?php
include "includes/db.php";

// Kom je hier zonder formulier? Dan is er niets besteld.
$product = false;
if (isset($_POST['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
    $stmt->execute([$_POST['id']]);
    $product = $stmt->fetch();
}
?>
<?php include "includes/header.php"; ?>

<?php if (!$product) { ?>

    <p class="melding">Er is nog niets besteld. <a href="index.php">Bekijk onze sneakers</a>.</p>

<?php } else { ?>

    <?php
    // htmlspecialchars: wat de klant typt, wordt nooit als HTML uitgevoerd
    $voornaam = htmlspecialchars($_POST['voornaam']);
    $aantalBesteld = (int) $_POST['aantal'];
    $totaal = $aantalBesteld * $product['prijs'];
    ?>

    <div class="bedankt">
        <p class="groot-icoon">🎉</p>
        <h2>Bedankt, <?php echo $voornaam; ?>!</h2>
        <p>Je bestelling van de <strong><?php echo $product['naam']; ?></strong> is ontvangen.</p>
        <p><?php echo $aantalBesteld; ?> &times; &euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?>
           = <strong>&euro; <?php echo number_format($totaal, 2, ',', '.'); ?></strong></p>
        <a href="index.php" class="knop knop-pijl">Verder winkelen <span>→</span></a>
    </div>

    <!-- Challenge 4.5: confetti, met PHP 60 snippers met een willekeurige plek, kleur en snelheid -->
    <div class="confetti">
        <?php for ($i = 0; $i < 60; $i++) { ?>
            <span style="left: <?php echo rand(0, 100); ?>%; background-color: hsl(<?php echo rand(0, 360); ?>, 85%, 60%); animation-duration: <?php echo rand(20, 45) / 10; ?>s; animation-delay: <?php echo rand(0, 20) / 10; ?>s;"></span>
        <?php } ?>
    </div>

<?php } ?>

<?php include "includes/footer.php"; ?>
