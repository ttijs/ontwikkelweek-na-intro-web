# 🐘 Level 8 – PHP + CSS: slimme webshop

**Tijd:** ± 1,5 uur · **Max XP:** 90
**Je leert:** een kolom toevoegen in je database, met `if` een class toevoegen, `$_GET` voor een filter, CSS laten afhangen van je data

Tot nu toe was je CSS voor alle producten hetzelfde. Maar wat als een product uitverkocht is? Of net binnen? Dan wil je dat je webshop dat **zelf** laat zien. De database weet het, PHP zet er een class op, en CSS maakt het mooi.

> 🐳 Start eerst je Docker-stack en open phpMyAdmin (http://localhost/phpmyadmin/) met je database `mijn_webshop`.

> 💾 Pas je de database aan? Exporteer hem aan het eind opnieuw als `database.sql` in je map `mijn_webshop`, net als in workshop 9. Anders staat je nieuwe kolom niet op GitHub.

---

## Het patroon: van database naar class

Bij alle challenges in dit level doe je hetzelfde trucje:

```php
<div class="product <?php if ($product['voorraad'] == 0) { echo 'uitverkocht'; } ?>">
```

Is de voorraad 0? Dan wordt de HTML `<div class="product uitverkocht">`. Anders is het gewoon `<div class="product ">`. In je CSS maak je een regel voor `.uitverkocht`. Klaar!

---

## Challenge 8.1 – Uitverkocht! 🌶️🌶️ (20 XP)

**Stap 1 – database.** Voeg een kolom `voorraad` toe aan je tabel `producten`. Ga in phpMyAdmin naar het tabblad **SQL** en voer uit:

```sql
ALTER TABLE producten ADD voorraad INT NOT NULL DEFAULT 10;
```

Zet bij **twee** van je producten de voorraad op `0` (met Wijzigen / Edit).

**Stap 2 – PHP.** Gebruik het patroon hierboven in je `foreach` op de overzichtspagina.

**Stap 3 – CSS.** Een uitverkocht product:

- [ ] heeft een **grijze** foto: `filter: grayscale(100%);` en is een beetje doorzichtig (`opacity: 0.6;`);
- [ ] heeft een schuine rode band met **UITVERKOCHT** over de foto. Maak hem met `.uitverkocht::after` (level 6) en `position: absolute;` (level 4). Vergeet niet dat `.product` dan `position: relative;` nodig heeft;
- [ ] krijgt **geen** zweef-effect bij hover (zet `transform: none;` bij `.uitverkocht:hover`);
- [ ] **Extra:** toon op de detailpagina geen knop *Bestellen* als de voorraad 0 is, maar een grijze tekst *Helaas, uitverkocht*. Dit doe je met een `if` / `else` in PHP.

---

## Challenge 8.2 – Nieuw binnen 🌶️🌶️ (20 XP)

Producten die minder dan 14 dagen geleden zijn toegevoegd, krijgen een badge **NIEUW** met een glimmend effect.

**Stap 1 – database:**

```sql
ALTER TABLE producten ADD toegevoegd DATE;
```

Geef al je producten een datum (formaat `2026-12-01`). Zet er minstens één op de datum van vandaag.

**Stap 2 – PHP.** Bereken hoeveel dagen geleden het product is toegevoegd:

```php
<?php
// Hoeveel dagen geleden is dit product toegevoegd?
$dagen = (time() - strtotime($product['toegevoegd'])) / 86400;   // 86400 seconden = 1 dag
?>
```

- [ ] Toon `<span class="badge nieuw">NIEUW</span>` als `$dagen` kleiner is dan 14.

**Stap 3 – CSS: een glimmende badge.** Een lichtstreep glijdt over de badge:

- [ ] Geef `.nieuw` een `position: relative;` en `overflow: hidden;`.
- [ ] Maak met `.nieuw::after` een schuine witte, half doorzichtige streep (`linear-gradient` van transparent naar wit naar transparent).
- [ ] Laat de streep met een `@keyframes glimmen` van links buiten de badge naar rechts buiten de badge schuiven, elke 2 seconden.

> 🧠 Zo kan je SALE-badge uit level 4 ook uit de database komen. Bedenk zelf hoe: welke kolom heb je nodig?

---

## Challenge 8.3 – Sterren-beoordeling 🌶️🌶️ (20 XP)

Elk product krijgt een beoordeling van 0 tot 5 sterren, bijvoorbeeld 3,5. Je toont dat met **sterren die voor een deel gevuld zijn**, met alleen CSS.

**Stap 1 – database:**

```sql
ALTER TABLE producten ADD beoordeling DECIMAL(2,1) NOT NULL DEFAULT 4.0;
```

Geef elk product een andere beoordeling, bijvoorbeeld 3.5, 4.8 of 2.0.

**Stap 2 – het idee.** Je legt twee rijen sterren op elkaar: een grijze en een gele. Van de gele rij laat je maar een deel zien. Bij 3,5 sterren is dat 3,5 / 5 = 70%.

```php
<?php $procent = $product['beoordeling'] / 5 * 100; ?>

<div class="sterren">
    <div class="sterren-vol" style="width: <?php echo $procent; ?>%;">★★★★★</div>
    ★★★★★
</div>
```

> 🧠 Normaal zet je geen CSS in je HTML. Hier is het een uitzondering: de breedte komt uit de database en is voor elk product anders.

**Stap 3 – CSS:**

- [ ] `.sterren` is `position: relative;`, `display: inline-block;` en grijs.
- [ ] `.sterren-vol` ligt er met `position: absolute; top: 0; left: 0;` precies overheen, is geel (`#f5b301`) en heeft `overflow: hidden;` en `white-space: nowrap;`.
- [ ] Zet ernaast het cijfer: *(3,5)*. Gebruik `number_format` zoals in workshop 10, met 1 cijfer achter de komma.
- [ ] **Extra:** laat de gele sterren bij het laden van de pagina van 0 naar hun breedte "vollopen" met een animatie.

---

## Challenge 8.4 – Filterknoppen met actieve knop 🌶️🌶️🌶️ (30 XP)

Dit is ook een bonusonderdeel van je eindopdracht! Boven je producten staan knoppen per categorie: *Alles*, *Hardlopen*, *Basketbal*, *Lifestyle*. Klik je erop, dan zie je alleen die producten. De knop van de gekozen categorie ziet er "ingedrukt" uit.

**Stap 1 – database.** Heb je nog geen kolom `categorie`? Voeg hem toe:

```sql
ALTER TABLE producten ADD categorie VARCHAR(50);
```

Geef elk product een categorie.

**Stap 2 – de knoppen.** Het zijn gewone links met een parameter, net als `detail.php?id=3`:

```html
<div class="filters">
    <a href="index.php" class="filter">Alles</a>
    <a href="index.php?categorie=Hardlopen" class="filter">Hardlopen</a>
    <a href="index.php?categorie=Basketbal" class="filter">Basketbal</a>
    <a href="index.php?categorie=Lifestyle" class="filter">Lifestyle</a>
</div>
```

**Stap 3 – de juiste producten ophalen.** Bovenaan `index.php`:

```php
<?php
include "includes/db.php";

if (isset($_GET['categorie'])) {
    // Alleen de producten uit deze categorie
    $gekozen = $_GET['categorie'];
    $stmt = $pdo->prepare("SELECT * FROM producten WHERE categorie = ?");
    $stmt->execute([$gekozen]);
    $producten = $stmt->fetchAll();
} else {
    // Geen categorie gekozen: alles
    $gekozen = "";
    $producten = $pdo->query("SELECT * FROM producten")->fetchAll();
}
?>
```

> 🔒 Waarom `prepare` met een `?` en niet de categorie direct in de SQL plakken? Omdat een bezoeker zelf iets in de adresbalk kan typen. Met `?` kan niemand jouw SQL veranderen. Dit heet **SQL-injectie voorkomen**. Zoek het op en leg het uit in je oplevergesprek!

**Stap 4 – zelf doen:**

- [ ] Geef de knop van de gekozen categorie de class `actief`. Gebruik het patroon van dit level: `<?php if ($gekozen == "Hardlopen") { echo "actief"; } ?>`. Vergeet de knop *Alles* niet (die is actief als `$gekozen` leeg is).
- [ ] Maak de filterknoppen in CSS: ronde "pillen" (`border-radius: 999px;`) met een rand in je hoofdkleur. De `.actief`-knop is gevuld met je hoofdkleur en heeft witte tekst.
- [ ] Zet de knoppen naast elkaar met flexbox en `gap`. Op een telefoon mogen ze doorlopen naar een nieuwe rij.
- [ ] **Extra:** maak de knoppen niet met de hand, maar haal de categorieën uit de database met `SELECT DISTINCT categorie FROM producten` en een `foreach`. Voeg je een product met een nieuwe categorie toe, dan verschijnt de knop vanzelf!
