<?php
include "includes/db.php";

$id = 0;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
?>
<?php include "includes/header.php"; ?>

<a href="index.php" class="terug">Terug naar alle sneakers</a>

<?php if (!$product) { ?>

    <p class="melding">Kies eerst een sneaker uit het overzicht.</p>

<?php } else { ?>

    <h2>Bestellen</h2>

    <!-- Boven het formulier: welk product bestel je? -->
    <div class="bestelt">
        <img src="images/<?php echo $product['afbeelding']; ?>" alt="<?php echo $product['naam']; ?>">
        <div>
            <p>Je bestelt:</p>
            <h3><?php echo $product['naam']; ?></h3>
            <p class="prijs">&euro; <?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>
        </div>
    </div>

    <!-- Challenge 6.2 en 6.3: het formulier denkt mee -->
    <form class="formulier" method="post" action="bedankt.php">
        <!-- Verborgen veld: zo weet bedankt.php welk product besteld is -->
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

        <div class="veld">
            <label for="voornaam">Voornaam</label>
            <input type="text" id="voornaam" name="voornaam" placeholder="Bijvoorbeeld: Sanne" required>
        </div>

        <div class="veld">
            <label for="achternaam">Achternaam</label>
            <input type="text" id="achternaam" name="achternaam" placeholder="Bijvoorbeeld: de Vries" required>
        </div>

        <div class="veld">
            <label for="email">E-mailadres</label>
            <input type="email" id="email" name="email" placeholder="naam@voorbeeld.nl" required>
        </div>

        <div class="veld">
            <label for="aantal">Aantal</label>
            <input type="number" id="aantal" name="aantal" min="1" max="10" value="1" placeholder="1" required>
        </div>

        <div class="veld">
            <label for="maat">Maat</label>
            <select id="maat" name="maat">
                <option>40</option>
                <option>41</option>
                <option selected>42</option>
                <option>43</option>
                <option>44</option>
                <option>45</option>
            </select>
        </div>

        <div class="veld">
            <label for="opmerking">Opmerking</label>
            <textarea id="opmerking" name="opmerking" rows="3" placeholder="Iets wat we moeten weten?"></textarea>
        </div>

        <!-- Challenge 6.3 extra: schuifschakelaar -->
        <div class="veld schakelaar">
            <input type="checkbox" id="nieuwsbrief" name="nieuwsbrief">
            <label for="nieuwsbrief">Stuur mij de nieuwsbrief</label>
        </div>

        <!-- Challenge 6.3: eigen vinkje -->
        <div class="veld vinkje">
            <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
            <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>
        </div>

        <input type="submit" value="Bestelling plaatsen" class="knop knop-duw">
    </form>

<?php } ?>

<?php include "includes/footer.php"; ?>
