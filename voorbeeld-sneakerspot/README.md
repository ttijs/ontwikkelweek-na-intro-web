# SneakerSpot – voorbeelduitwerking CSS Challenges

Dit is de SneakerSpot-webshop uit de workshops, met **alle challenges** uit de lessenserie *Pimp je webshop* erin verwerkt. Bedoeld voor docenten: om te laten zien wat er mogelijk is (kick-off), en als antwoordmodel.

> De foto's in `images/` zijn simpele voorbeeldplaatjes. Vervang ze door de foto's uit de workshops (zelfde bestandsnamen) of door echte productfoto's.

## Installeren (Docker-stack uit workshop 8a)

1. Kopieer de map `voorbeeld-sneakerspot` naar de webmap van je Docker-stack (waar ook `workshop_8` en `mijn_webshop` staan).
2. Open phpMyAdmin (http://localhost/phpmyadmin/, `root` / `root`), ga naar het tabblad **SQL**, plak de inhoud van `database.sql` en klik op **Starten (Go)**. Er komt een eigen database `sneakerspot_challenges`. De databases `webshop` en `mijn_webshop` blijven gewoon werken.
3. Open http://localhost/voorbeeld-sneakerspot/.

## Pagina's

| Pagina | Wat zie je |
| --- | --- |
| `index.php` | Overzicht: filters, grid, uitgelicht product, badges, uitverkocht, sterren, fade-in en zweven |
| `detail.php?id=1` | Detail met tooltip bij de prijs en duwknop. Probeer ook `id=2` (uitverkocht) en `id=99` (bestaat niet) |
| `bestellen.php?id=3` | Formulier dat meedenkt, eigen vinkje en schuifschakelaar |
| `bedankt.php` | Bedankt met naam, product en totaal, plus confetti (via het formulier) |
| `speeltuin.php` | Vier knoppen, flipkaarten en glas-effect |
| `spel.php` | Kraskaart, Vang de sneaker en de lampjespuzzel |
| `speedrun.html` | Losse uitwerking van de speedrun-kaart |

## Waar staat welke challenge?

In `css/style.css` heeft elke challenge een eigen blok, bijvoorbeeld `/* === Challenge 4.2 – Badges === */`. Zoek met Ctrl+F op het nummer.

| Challenge | CSS | HTML / PHP |
| --- | --- | --- |
| 1.1 – 1.3 Spelletjes | – | zie antwoorden hieronder |
| 1.4 Speedrun | `speedrun.html` | `speedrun.html` |
| 2.1 Zwevende kaarten | `.product`, `.product:hover` | `index.php` |
| 2.2 Inzoomende foto | `.foto` | `<div class="foto">` in `index.php` |
| 2.3 Knoppen met karakter | `.knop-duw`, `.knop-vul`, `.knop-pijl`, `.knop-gloei` | `speeltuin.php`, Bekijk en Bestellen |
| 2.4 Menu met streep | `#menu a` | `includes/header.php` |
| 2.5 Flipkaart | `.flip` | `speeltuin.php` |
| 3.1 Variabelen | `:root` | – |
| 3.2 Google Fonts | `--font-kop`, `--font-tekst` | `<link>` in `header.php` |
| 3.3 Gradients | `#header`, `.gradient-tekst` | `header.php` |
| 3.4 Dark mode | `@media (prefers-color-scheme: dark)` | – |
| 3.5 Glas-effect | `.glas-vak`, `.glas-kaart` | `speeltuin.php` |
| 4.1 Fade-in | `@keyframes verschijnen`, `.product:nth-child` | – |
| 4.2 SALE-badge | `.badges`, `.sale` | `index.php` (kolom `sale`) |
| 4.3 Lopende banner | `.banner` | `header.php` |
| 4.4 Winkelwagen | `.winkelwagen`, `.aantal` | `header.php` (`$inWinkelwagen`) |
| 4.5 Confetti | `.confetti` | `bedankt.php` (`for`-loop met `rand()`) |
| 5.1 Grid | `.producten` | – |
| 5.2 Uitgelicht | `.uitgelicht`, `.topper` | `index.php` (`$teller`) |
| 5.3 Responsive | `@media (max-width: 700px)` | viewport-meta in `header.php` |
| 5.4 Hamburgermenu | `#menu-knop`, `.hamburger` | `header.php` |
| 6.1 ::before / ::after | `#menu li:nth-child`, `.terug::before`, `h2::after` | – |
| 6.2 Formulier | `.veld input...` | `bestellen.php` |
| 6.3 Eigen vinkje | `.vinkje`, `.schakelaar` | `bestellen.php` |
| 6.4 Tooltip | `.prijs[data-tip]` | `detail.php` |
| 7.1 Kraskaart | `.kraskaart`, `.kraslaag` | `spel.php` |
| 7.2 Vang de sneaker | `.vangspel`, `.vangmij`, `#gewonnen:target` | `spel.php` |
| 7.3 Lampjespuzzel | `.puzzel`, `counter` | `spel.php` |
| 8.1 Uitverkocht | `.uitverkocht` | `index.php`, `detail.php` (kolom `voorraad`) |
| 8.2 Nieuw binnen | `.nieuw` | `index.php` (kolom `toegevoegd`) |
| 8.3 Sterren | `.sterren`, `.sterren-vol` | `index.php`, `detail.php` (kolom `beoordeling`) |
| 8.4 Filterknoppen | `.filters`, `.filter.actief` | `index.php` (`$_GET`, `prepare`, `SELECT DISTINCT`) |

## Antwoorden level 1

**CSS Diner, level 1 – 14**

| Level | Antwoord | Level | Antwoord |
| --- | --- | --- | --- |
| 1 | `plate` | 8 | `bento orange.small` |
| 2 | `bento` | 9 | `plate, bento` |
| 3 | `#fancy` | 10 | `*` |
| 4 | `plate apple` | 11 | `plate *` |
| 5 | `#fancy pickle` | 12 | `plate + apple` |
| 6 | `.small` | 13 | `bento ~ pickle` |
| 7 | `orange.small` | 14 | `plate > apple` |

**Flexbox Defense** en **Grid Garden** hebben meerdere goede antwoorden. Laat studenten bij het aftekenen uitleggen welke eigenschap ze gebruikten.

## Kleine verschillen met de challenge-teksten

- **Badges (4.2):** een product kan hier meerdere badges hebben (topper, sale, nieuw). Daarom staat niet `.badge` zelf op `position: absolute`, maar een blok `.badges` om ze heen.
- **Tooltip (6.4):** de selector is `.prijs[data-tip]`, zodat prijzen zonder `data-tip` (op het overzicht) geen leeg ballonnetje krijgen.
- **Uitgelicht (5.2):** alleen bij *Alles*; kies je een categorie, dan zijn alle kaarten even groot.
