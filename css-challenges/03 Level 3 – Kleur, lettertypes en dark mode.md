# 🌈 Level 3 – Kleur, lettertypes en dark mode

**Tijd:** ± 1,5 uur · **Max XP:** 80
**Je leert:** CSS-variabelen, Google Fonts, `linear-gradient`, `prefers-color-scheme`, `backdrop-filter`

Je hebt een kleurenpalet van hooguit 3 kleuren. Maar die kleuren staan nu op tien plekken in je CSS. Wil je oranje veranderen in groen, dan moet je overal zoeken. Dat kan slimmer.

---

## Challenge 3.1 – Je palet in variabelen 🌶️ (10 XP)

Een **CSS-variabele** is een naam voor een waarde. Je zet ze bovenaan in `:root` (dat is de hele pagina):

```css
/* Mijn kleurenpalet */
:root {
    --hoofdkleur: #d9480f;
    --hoofdkleur-donker: #b33c0c;
    --achtergrond: #f4f4f4;
    --tekst: #333333;
    --kaart: #ffffff;
}
```

Je gebruikt een variabele met `var()`:

```css
.knop {
    background-color: var(--hoofdkleur);
}
```

- [ ] Zet alle kleuren van je webshop in variabelen in `:root`.
- [ ] Vervang overal in je CSS de kleurcodes door `var(--...)`.
- [ ] **Test:** verander alleen `--hoofdkleur` in een andere kleur. Verandert je hele webshop mee? Dan heb je het goed gedaan.

> 💡 Op https://coolors.co kun je met de spatiebalk kleurenpaletten laten maken. Druk op het slotje om een kleur vast te zetten die je mooi vindt.

---

## Challenge 3.2 – Een eigen lettertype 🌶️ (10 XP)

Arial is veilig, maar saai. Op Google Fonts staan honderden gratis lettertypes.

1. Ga naar https://fonts.google.com en kies een lettertype dat bij je webshop past. Taarten? Kies iets ronds en vriendelijks. Games? Kies iets stoers of pixelachtigs.
2. Klik op **Get font** en dan **Get embed code**.
3. Kopieer de `<link>`-regels naar de `<head>` van je pagina (of naar je `header.php`, dan heb je het op alle pagina's).
4. Gebruik het in je CSS met `font-family`.

- [ ] Kies **één** lettertype voor de koppen (`h1, h2, h3`) en houd een rustig lettertype voor de gewone tekst.
- [ ] Zet de lettertypes ook in variabelen: `--font-kop` en `--font-tekst`.

> ⚠️ Twee lettertypes is genoeg. Meer maakt het onrustig.

---

## Challenge 3.3 – Gradient-header 🌶️🌶️ (20 XP)

Een **gradient** is een kleurverloop. Je gebruikt het als achtergrond:

```css
#header {
    background: linear-gradient(135deg, var(--hoofdkleur), var(--hoofdkleur-donker));
}
```

`135deg` is de richting: schuin van linksboven naar rechtsonder.

- [ ] Geef je header een gradient met kleuren uit je palet.
- [ ] Maak ook de **tekst** van je `<h1>` een gradient. Dat gaat zo:

```css
.gradient-tekst {
    background: linear-gradient(90deg, #ff6b6b, #feca57);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}
```

- [ ] **Extra:** laat de gradient bewegen. Maak `background-size: 200% 100%;` en verander bij hover de `background-position`. Of wacht tot level 4 en doe het met een animatie.

> 💡 Op https://cssgradient.io kun je een gradient klikken en de code kopiëren.

---

## Challenge 3.4 – Dark mode 🌶️🌶️ (20 XP)

Veel mensen hebben hun telefoon of laptop in donkere modus. Je webshop kan dat zien en zich aanpassen. Omdat je kleuren nu in variabelen staan (challenge 3.1), is dat makkelijk: je geeft de variabelen gewoon andere waarden.

```css
/* Donkere modus: alleen als de gebruiker dat heeft ingesteld */
@media (prefers-color-scheme: dark) {
    :root {
        --achtergrond: #121212;
        --kaart: #1e1e1e;
        --tekst: #eeeeee;
    }
}
```

- [ ] Maak een dark mode voor je webshop.
- [ ] Test het: open DevTools (F12) → klik op de drie puntjes → **More tools** → **Rendering** → zoek **Emulate CSS media feature prefers-color-scheme** en kies `dark`.
- [ ] Controleer alle vier de pagina's. Is alle tekst goed leesbaar? Ook in het formulier?

> 💡 Puur zwart (`#000000`) met puur wit is vermoeiend om te lezen. Donkergrijs met lichtgrijs is prettiger.

---

## Challenge 3.5 – Glas-effect 🌶️🌶️ (20 XP)

Het "glas-effect" (glassmorphism) zie je in iOS en Windows: een half doorzichtig vlak dat de achtergrond wazig maakt.

- [ ] Geef je `body` een kleurrijke achtergrond: een gradient of een grote foto met `background-size: cover;` en `background-attachment: fixed;`.
- [ ] Maak je productkaarten van "glas":

```css
.product {
    background-color: rgba(255, 255, 255, 0.2);   /* wit, 20% zichtbaar */
    backdrop-filter: blur(10px);                  /* maakt wat erachter zit wazig */
    border: 1px solid rgba(255, 255, 255, 0.3);
}
```

- [ ] Zorg dat de tekst op de kaarten nog goed leesbaar is. Is dat niet zo? Pas de doorzichtigheid of de tekstkleur aan.

> 🧠 Je ziet het effect alleen als er iets **achter** de kaart zit. Op een witte achtergrond lijkt er niks te gebeuren. Haal dus de witte achtergrond van `#content` weg (of maak die ook doorzichtig).
