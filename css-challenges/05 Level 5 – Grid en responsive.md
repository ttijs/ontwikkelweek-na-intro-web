# 📱 Level 5 – Grid en responsive

**Tijd:** ± 2 uur · **Max XP:** 80
**Je leert:** CSS Grid, `repeat()`, `minmax()`, media queries, `:checked`

Je productkaarten zijn nu precies 293px breed, omdat je container 960px breed is. Op een telefoon past dat niet. Meer dan de helft van de mensen shopt op hun telefoon, dus daar ga je iets aan doen.

---

## Challenge 5.1 – Productkaarten met Grid 🌶️ (10 XP)

Met flexbox moest je zelf uitrekenen hoe breed een kaart is. Met **CSS Grid** zeg je gewoon: *zoveel kolommen, verdeel de ruimte maar*.

Vervang je CSS van `.producten`:

```css
.producten {
    display: grid;
    grid-template-columns: repeat(3, 1fr);   /* 3 kolommen, elk 1 deel van de ruimte */
    gap: 20px;
}
```

- [ ] Haal bij `.product` de regel `width: 293px;` weg. Die is niet meer nodig!
- [ ] Probeer `repeat(4, 1fr)` en `repeat(2, 1fr)`. Wat gebeurt er?
- [ ] Nu de magie. Vervang de regel door:

```css
grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
```

- [ ] Maak je browservenster smaller en breder. Wat doet deze regel? Leg het in eigen woorden uit in een commentaarregel boven de code.

> 🧠 `fr` betekent *fraction*: een deel van de vrije ruimte. `minmax(220px, 1fr)` betekent: *minstens 220px, maar groei mee als er ruimte is.*

---

## Challenge 5.2 – Een uitgelicht product 🌶️🌶️ (20 XP)

Eén product is de topper van de week. Die kaart is twee keer zo groot als de rest.

- [ ] Geef de eerste kaart een extra class: `<div class="product uitgelicht">`.
- [ ] Laat hem met Grid **2 kolommen breed** en **2 rijen hoog** zijn:

```css
.uitgelicht {
    grid-column: span 2;
    grid-row: span 2;
}
```

- [ ] Zorg dat de foto in de uitgelichte kaart ook groter wordt (`height` aanpassen).
- [ ] Geef hem een label "⭐ Topper van de week" (gebruik je badge uit challenge 4.2 als je die hebt).

> 🐘 **In je PHP-loop:** alle kaarten komen uit dezelfde `foreach`. Hoe geef je alleen de eerste de class `uitgelicht`? Twee manieren:
> 1. Met CSS: `.product:first-child` in plaats van een extra class. Geen PHP nodig!
> 2. Met PHP: houd een teller bij, of voeg in de database een kolom `uitgelicht` toe (0 of 1) en echo de class als die 1 is.

---

## Challenge 5.3 – Mobielvriendelijk met media queries 🌶️🌶️ (20 XP)

Een **media query** is een `if` voor CSS: *als het scherm smaller is dan ..., doe dan ...*

```css
/* Alleen op schermen tot 700px breed */
@media (max-width: 700px) {
    .detail {
        flex-direction: column;   /* foto boven de tekst in plaats van ernaast */
    }
}
```

**Stap 1 – laat de container meegroeien**

- [ ] Verander bij `#container` de regel `width: 960px;` in `max-width: 960px;`.
- [ ] Zet in de `<head>` van al je pagina's (of in `header.php`) deze regel, als die er nog niet staat:

```html
<meta name="viewport" content="width=device-width, initial-scale=1">
```

**Stap 2 – test op een "telefoon"**

- [ ] Open DevTools (F12) en klik op het icoontje met de telefoon en tablet (Toggle device toolbar). Kies bovenaan een **iPhone**.

**Stap 3 – repareer wat er misgaat.** Maak een media query en zorg dat op een telefoon:

- [ ] de detailpagina de foto **boven** de tekst zet, en de foto de hele breedte heeft (`width: 100%;`);
- [ ] de header de naam en het menu **onder elkaar** zet;
- [ ] het bestelformulier de hele breedte gebruikt;
- [ ] alles goed leesbaar is zonder in te zoomen, en er geen horizontale scrollbalk is.

> 🔎 **Zoek de boosdoener:** is er toch een horizontale scrollbalk? Zet tijdelijk `* { outline: 1px solid red; }` in je CSS. Nu zie je van elk element de randen en zie je welk element te breed is.

---

## Challenge 5.4 – Hamburgermenu zonder JavaScript 🌶️🌶️🌶️ (30 XP)

Op een telefoon is er geen ruimte voor een menu naast je logo. Daarom zie je vaak een **hamburger** ☰: klik erop, en het menu klapt open. Dat kan met alleen CSS, met een slim trucje: een verstopt vinkje.

**De HTML** (in je header):

```html
<div id="header">
    <h1>SneakerSpot</h1>

    <input type="checkbox" id="menu-knop">
    <label for="menu-knop" class="hamburger">☰</label>

    <ul id="menu">
        <li><a href="index.php">Producten</a></li>
        <li><a href="#">Over ons</a></li>
        <li><a href="#">Contact</a></li>
    </ul>
</div>
```

**Het trucje:**

- Klik je op een `<label>`, dan wordt het vinkje waar het bij hoort aan- of uitgezet. Dat weet je nog van je formulier!
- In CSS kun je met `:checked` kijken of een vinkje aan staat.
- Met `~` selecteer je een element dat **na** het vinkje komt, bij dezelfde ouder.

```css
/* Als het vinkje aan staat: laat het menu zien */
#menu-knop:checked ~ #menu {
    display: flex;
}
```

**Zelf doen:**

- [ ] Verstop het vinkje altijd (`display: none;`). Je klikt alleen op het label.
- [ ] Verstop de hamburger op een **groot** scherm.
- [ ] Op een **klein** scherm (media query!): toon de hamburger, verstop het menu, en toon het menu onder elkaar als het vinkje aan staat.
- [ ] **Extra:** laat het menu soepel openschuiven in plaats van in één keer verschijnen. Tip: `display` kun je niet animeren, maar `max-height` wel. Ga van `max-height: 0; overflow: hidden;` naar `max-height: 300px;`.
- [ ] **Extra:** verander de ☰ in een ✕ als het menu open is. Hoe doe je dat met alleen CSS? (Tip: level 6, `::after` met `content`.)
