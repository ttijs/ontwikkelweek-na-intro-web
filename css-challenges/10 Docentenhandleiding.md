# 🧑‍🏫 Docentenhandleiding – Pimp je webshop

> Deze pagina is voor docenten. Zet hem in Notion op een plek die studenten niet zien, of verwijder hem voor je de lessenserie deelt.

## Presentatie

Start dag 1 met de kick-off-presentatie: werkwijze, niveaus en XP, en de planning over 2,5 dag. Er staan ook "Vandaag"-slides in voor dag 2 en dag 3.

📎 [Kick-off – Pimp je webshop.pptx](Kick-off-Pimp-je-webshop.pptx)

## In het kort

- **Doelgroep:** eerstejaars Software Developer (mbo 4), direct na de module Webdevelopment (4 weken HTML, CSS, PHP, MySQL, eindproduct: eigen webshop in `mijn_webshop`).
- **Duur:** ± 14 uur, bijvoorbeeld 4 dagdelen van 3,5 uur, of verspreid over 2 weken.
- **Werkvorm:** challenges met XP en rangen. Studenten werken zelfstandig of in duo's in hun eigen webshop. De docent start elk level met een korte demo (10–15 min).
- **Aansluiting:** de challenges gebruiken de classes en id's uit de SneakerSpot-workshops: `#container`, `#header`, `#menu`, `#content`, `#footer`, `.producten`, `.product`, `.prijs`, `.knop`, `.detail`, `.formulier`, `.veld`, `.vinkje`.
- **Doorwerking naar de eindopdracht:** veel challenges leveren direct punten op de rubric op (niveau 3 "eigen herkenbare stijl", "netjes opgemaakt formulier", flex-wrap/responsive, en de bonus "filter op categorie").

## Voorgestelde planning

| Dagdeel | Programma | Tijd |
| --- | --- | --- |
| 1 | Kick-off: demo van een "gepimpte" SneakerSpot, uitleg XP en rangen · **Level 1** (spelletjes + speedrun) · **Level 2** (hover en transitions) | 3,5 uur |
| 2 | **Level 3** (kleur, fonts, dark mode) · **Level 4** (animaties) | 3,5 uur |
| 3 | **Level 5** (grid en responsive) · **Level 6** (pseudo-elementen, formulier) | 3,5 uur |
| 4 | **Level 7** (CSS-spel) · **Level 8** (PHP + CSS) · **Eindbaas** (Makeover Show en reflectie) | 3,5 uur |

**Differentiatie:**
- Studenten die achterlopen doen per level alleen de 🌶️-challenges. Dat is samen ± 8 uur werk en geeft een goede basis.
- Snelle studenten doen alle 🌶️🌶️🌶️-challenges en de *Nog niet genoeg?*-lijst bij de eindbaas.
- Level 8 kan alleen met een werkende Docker-stack. Werkt die niet bij een student? Laat level 8 dan over aan de inhaaldag en doe eerst level 7.

**Tips:**
- Zet een **XP-scorebord** op het whiteboard of in een gedeelde sheet. Werk met voornaam of een zelfgekozen gamertag.
- De **speedrun (1.4)** werkt goed als energizer aan het begin van een dagdeel. Je kunt hem herhalen met een andere kaart.
- Doe aan het begin van een dagdeel samen het **dagelijkse puzzeltje van CSS Battle** (5 minuten).
- Vraag bij het aftekenen van een challenge steeds: *Welke regel zorgt hiervoor?* Dat sluit aan bij de eis uit het oplevergesprek: wat je niet kunt uitleggen, telt niet mee.

---

## Uitwerkingen

Een **complete voorbeeldwebshop** met alle challenges erin staat in de map `voorbeeld-sneakerspot` in de GitHub-repo (PHP + MySQL, met `database.sql`). In `css/style.css` staat elke challenge in een eigen blok met het nummer erbij.

Hieronder staan uitwerkingen van de challenges waar studenten het vaakst op vastlopen.

### 4.1 – Let op bij fade-in

Gebruik `animation-fill-mode: backwards`, niet `both` of `forwards`. Met `both` blijft na de animatie `transform: translateY(0)` vastgehouden, en dat wint van `.product:hover`: het zweven uit 2.1 werkt dan niet meer. Dit is een mooie vraag voor studenten die beide challenges gedaan hebben.

### 2.3 – Vulknop

```css
.knop-vul {
    display: inline-block;
    padding: 8px 16px;
    border: 2px solid #d9480f;
    border-radius: 4px;
    color: #d9480f;
    text-decoration: none;
    background: linear-gradient(to right, #d9480f 50%, transparent 50%);
    background-size: 200% 100%;
    background-position: right;
    transition: background-position 0.4s, color 0.4s;
}

.knop-vul:hover {
    background-position: left;
    color: #ffffff;
}
```

### 2.5 – Flipkaart

```css
.flip {
    perspective: 1000px;
    height: 340px;
}

.flip-binnen {
    position: relative;
    height: 100%;
    transform-style: preserve-3d;
    transition: transform 0.6s;
}

.flip:hover .flip-binnen {
    transform: rotateY(180deg);
}

.voorkant,
.achterkant {
    position: absolute;
    inset: 0;
    backface-visibility: hidden;
    border-radius: 8px;
    padding: 15px;
    background-color: #ffffff;
}

.achterkant {
    transform: rotateY(180deg);
}
```

### 3.4 – Dark mode

Werkt alleen als in 3.1 echt **alle** kleuren in variabelen staan. Veelgemaakte fout: `#content { background-color: #ffffff; }` is blijven staan, waardoor de tekst wit-op-wit wordt.

### 4.2 – Pulserende, schuine badge

```css
.product {
    position: relative;
}

.badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background-color: #e63946;
    color: #ffffff;
    font-weight: bold;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 4px;
    animation: pulseren 1.2s ease-in-out infinite;
}

@keyframes pulseren {
    0%, 100% { transform: rotate(-10deg) scale(1); }
    50%      { transform: rotate(-10deg) scale(1.15); }
}
```

### 4.3 – Lopende banner

```css
.banner {
    background-color: #111111;
    color: #ffffff;
    overflow: hidden;
}

.banner p {
    display: inline-block;
    white-space: nowrap;
    margin: 8px 0;
    animation: lopen 15s linear infinite;
}

.banner:hover p {
    animation-play-state: paused;
}

@keyframes lopen {
    from { transform: translateX(100vw); }
    to   { transform: translateX(-100%); }
}
```

### 4.5 – Confetti

```css
.confetti span {
    position: absolute;
    top: -20px;
    width: 10px;
    height: 20px;
    animation: vallen 3s linear infinite;
}

.confetti span:nth-child(1) { left: 5%;  background: #e63946; animation-duration: 2.5s; }
.confetti span:nth-child(2) { left: 15%; background: #f4a261; animation-delay: 0.4s; }
.confetti span:nth-child(3) { left: 25%; background: #2a9d8f; animation-duration: 3.5s; }
/* ...enzovoort */

@keyframes vallen {
    to { transform: translateY(110vh) rotate(720deg); }
}
```

PHP-variant:

```php
<div class="confetti">
    <?php for ($i = 0; $i < 50; $i++) { ?>
        <span style="left: <?php echo rand(0, 100); ?>%; animation-delay: <?php echo rand(0, 30) / 10; ?>s; background: hsl(<?php echo rand(0, 360); ?>, 80%, 60%);"></span>
    <?php } ?>
</div>
```

### 5.4 – Hamburgermenu

```css
#menu-knop,
.hamburger {
    display: none;
}

@media (max-width: 700px) {
    #header {
        flex-wrap: wrap;
    }

    .hamburger {
        display: block;
        font-size: 32px;
        cursor: pointer;
    }

    #menu {
        display: none;
        width: 100%;
        flex-direction: column;
        padding: 0;
    }

    #menu-knop:checked ~ #menu {
        display: flex;
    }
}
```

Let op: `~` werkt alleen omdat het vinkje en het menu dezelfde ouder (`#header`) hebben en het vinkje **vóór** het menu staat.

### 6.3 – Eigen vinkje

```css
.vinkje input[type="checkbox"]:checked {
    background-color: #d9480f;
}

.vinkje input[type="checkbox"]:checked::after {
    content: "✔";
    color: #ffffff;
    animation: ploppen 0.2s ease-out;
}

@keyframes ploppen {
    from { transform: scale(0); }
    to   { transform: scale(1); }
}
```

### 6.4 – Tooltip

```css
.prijs {
    position: relative;
    display: inline-block;
}

.prijs::after {
    content: attr(data-tip);
    position: absolute;
    bottom: 120%;
    left: 50%;
    transform: translateX(-50%);
    background-color: #222222;
    color: #ffffff;
    font-size: 12px;
    font-weight: normal;
    padding: 6px 10px;
    border-radius: 4px;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s;
}

.prijs::before {
    content: "";
    position: absolute;
    bottom: calc(120% - 10px);
    left: 50%;
    transform: translateX(-50%);
    border: 5px solid transparent;
    border-top-color: #222222;
    opacity: 0;
    transition: opacity 0.3s;
}

.prijs:hover::after,
.prijs:hover::before {
    opacity: 1;
}
```

### 7.1 – Kraskaart die weg blijft

```css
.kraslaag {
    transition: opacity 0.5s 999s;   /* terug: pas na 999 seconden */
}

.kraskaart:hover .kraslaag {
    opacity: 0;
    transition: opacity 2s;          /* heen: in 2 seconden */
}
```

### 7.3 – Lichtschakelaar-puzzel

```css
.puzzel {
    display: grid;
    grid-template-columns: repeat(3, 60px);
    gap: 10px;
    counter-reset: lampjes;
}

.puzzel input {
    position: absolute;
    opacity: 0;
}

.puzzel input:checked {
    counter-increment: lampjes;
}

.puzzel label {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background-color: #444444;
    cursor: pointer;
    transition: background-color 0.2s, box-shadow 0.2s;
}

.puzzel input:checked + label {
    background-color: #ffd60a;
    box-shadow: 0 0 20px #ffd60a;
}

.score,
.gewonnen {
    grid-column: 1 / -1;
}

.score::after {
    content: "Lampjes aan: " counter(lampjes) " / 9";
}

.gewonnen {
    display: none;
}
```

Antwoord op de extra vraag: CSS kan alleen elementen selecteren die **na** het aangeklikte element komen (`+` en `~`), en een klik kan maar één checkbox veranderen. Een lampje kan dus nooit zijn buren laten omschakelen. Daar is JavaScript voor nodig.

### 8.3 – Sterren

```css
.sterren {
    position: relative;
    display: inline-block;
    color: #cccccc;
    font-size: 20px;
}

.sterren-vol {
    position: absolute;
    top: 0;
    left: 0;
    color: #f5b301;
    overflow: hidden;
    white-space: nowrap;
}
```

### 8.4 – Actieve filterknop

```php
<div class="filters">
    <a href="index.php" class="filter <?php if ($gekozen == "") { echo "actief"; } ?>">Alles</a>
    <?php
    $categorieen = $pdo->query("SELECT DISTINCT categorie FROM producten")->fetchAll();
    foreach ($categorieen as $cat) { ?>
        <a href="index.php?categorie=<?php echo urlencode($cat['categorie']); ?>"
           class="filter <?php if ($gekozen == $cat['categorie']) { echo "actief"; } ?>">
            <?php echo htmlspecialchars($cat['categorie']); ?>
        </a>
    <?php } ?>
</div>
```

```css
.filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
}

.filter {
    padding: 6px 16px;
    border: 2px solid #d9480f;
    border-radius: 999px;
    color: #d9480f;
    text-decoration: none;
    transition: background-color 0.2s, color 0.2s;
}

.filter:hover,
.filter.actief {
    background-color: #d9480f;
    color: #ffffff;
}
```

---

## Aftekenen

Teken een challenge af als de student:

1. het effect laat zien in de **eigen** webshop (niet in een los voorbeeldbestand, behalve bij 1.4 en level 7);
2. kan aanwijzen welke CSS-regels het effect maken en in eigen woorden uitlegt wat ze doen;
3. de challenge heeft gecommit met een duidelijke commit-boodschap.

Gekopieerde code van internet (bijv. Animista, w3schools) is prima, **mits** de student hem kan uitleggen en er commentaar bij heeft gezet.
