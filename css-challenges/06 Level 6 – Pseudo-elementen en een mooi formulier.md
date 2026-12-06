# 🧩 Level 6 – Pseudo-elementen en een mooi formulier

**Tijd:** ± 1,5 uur · **Max XP:** 80
**Je leert:** `::before`, `::after`, `content`, `:focus`, `:valid`, `:invalid`, `appearance`, `attr()`

Met **pseudo-elementen** kun je met CSS iets toevoegen aan je pagina, zonder dat het in je HTML staat. Handig voor icoontjes, versieringen en tooltips.

```css
.prijs::before {
    content: "💰 ";
}
```

`::before` zet iets **vóór** de inhoud van het element, `::after` zet iets **erna**. Zonder `content` (al is het leeg: `content: "";`) verschijnt er niks.

---

## Challenge 6.1 – Iconen met ::before 🌶️ (10 XP)

- [ ] Zet met `::before` een emoji of teken vóór je menu-items. Bijvoorbeeld 🏠 voor *Producten* en ✉️ voor *Contact*. Tip: gebruik `:nth-child` om elk item een eigen icoon te geven.
- [ ] Zet met `::after` een pijltje `→` achter de link *Terug naar alle producten*, of draai het om en zet `←` ervoor.
- [ ] Maak een **lege** `::after` onder elke `<h2>`: een streepje van 60px breed en 4px hoog in je hoofdkleur. Zo krijgen je koppen een stoer accent.

```css
h2::after {
    content: "";
    display: block;
    width: 60px;
    height: 4px;
    background-color: var(--hoofdkleur);   /* of je eigen kleurcode */
    margin-top: 8px;
}
```

---

## Challenge 6.2 – Een formulier dat meedenkt 🌶️🌶️ (20 XP)

Je bestelformulier heeft al `required` en `type="email"`. De browser weet dus al of een veld goed is ingevuld. Met CSS kun je dat laten **zien**.

- [ ] Geef alle `input`, `select` en `textarea` in `.formulier` dezelfde stijl: de hele breedte, padding van 10px, een rand van 2px, afgeronde hoeken en een lettertype dat bij je webshop past (`font-family: inherit;`).
- [ ] Als je in een veld klikt (`:focus`), krijgt de rand je hoofdkleur en verdwijnt de blauwe standaardrand (`outline: none;`). Geef in plaats daarvan een zachte gloed met `box-shadow`.
- [ ] Een veld dat goed is ingevuld krijgt een groene rand, een veld dat fout is een rode. Maar **pas als de gebruiker iets heeft getypt**, anders is alles meteen rood:

```css
/* Alleen kleuren als er iets is ingevuld */
.formulier input:not(:placeholder-shown):valid {
    border-color: #2b9348;
}

.formulier input:not(:placeholder-shown):invalid {
    border-color: #d62828;
}
```

- [ ] Dit werkt alleen voor velden **met** een `placeholder`. Geef al je tekstvelden er één (al is het maar een spatie: `placeholder=" "`).
- [ ] Wordt je vinkje uit challenge 6.3 straks ook rood? Een checkbox heeft geen placeholder, dus `:not(:placeholder-shown)` is daar altijd waar. Maak je selector dan `.formulier input[placeholder]:not(:placeholder-shown):valid`: alleen velden mét een placeholder.
- [ ] Maak de verzendknop net zo mooi als je knoppen uit level 2.

> 🧠 `:not(...)` betekent *niet*. `:placeholder-shown` is waar als de placeholder nog zichtbaar is, dus als het veld leeg is. Samen: *als het veld niet leeg is*.

---

## Challenge 6.3 – Je eigen vinkje 🌶️🌶️ (20 XP)

Het standaard vinkje bij *Ik ga akkoord met de voorwaarden* is klein en grijs. Maak een eigen vinkje dat bij je webshop past.

```css
.vinkje input[type="checkbox"] {
    appearance: none;             /* standaard-uiterlijk weg */
    width: 24px;
    height: 24px;
    border: 2px solid var(--hoofdkleur);
    border-radius: 6px;
    cursor: pointer;
    display: inline-grid;
    place-content: center;        /* inhoud precies in het midden */
}
```

- [ ] Maak een regel voor `:checked` die de achtergrond in je hoofdkleur zet.
- [ ] Zet met `::after` een wit vinkje `✔` in het vakje, maar **alleen** als hij `:checked` is.
- [ ] Laat het vinkje "inploppen" met een kleine animatie (`scale(0)` naar `scale(1)`).
- [ ] **Extra:** maak er een **schuifschakelaar** van, zoals op je telefoon: een langwerpig vak met een rondje dat van links naar rechts schuift.

> ⚠️ Werkt je `::after` niet? Een `<input>` mag officieel geen `::after` hebben, maar met `appearance: none;` werkt het in Chrome, Edge en Firefox wel. Test het in je eigen browser.

---

## Challenge 6.4 – Tooltip bij de prijs 🌶️🌶️🌶️ (30 XP)

Als je met de muis over de prijs gaat, verschijnt er een tekstballonnetje: *Inclusief btw, gratis verzending vanaf € 50*.

**De HTML:**

```html
<p class="prijs" data-tip="Inclusief btw, gratis verzending vanaf € 50">&euro; 149,99</p>
```

`data-tip` is een attribuut dat je zelf verzint. Alles wat begint met `data-` mag.

**Het trucje:** met `attr()` haal je de tekst uit het attribuut naar je CSS:

```css
.prijs::after {
    content: attr(data-tip);
}
```

**Zelf doen:**

- [ ] Geef `.prijs` de regel `position: relative;` en `display: inline-block;`.
- [ ] Zet de tooltip met `position: absolute;` **boven** de prijs, gecentreerd. Tip: `bottom: 120%; left: 50%; transform: translateX(-50%);`
- [ ] Geef hem een donkere achtergrond, witte kleine tekst, padding, ronde hoeken en `white-space: nowrap;`.
- [ ] Verstop hem met `opacity: 0;` en laat hem bij `.prijs:hover::after` soepel verschijnen.
- [ ] Maak met `::before` een klein **driehoekje** onder het ballonnetje, zodat het naar de prijs wijst. Zoek op "CSS triangle border trick".

> 🐘 In PHP kun je de tooltip-tekst ook uit de database halen: `data-tip="<?php echo $product['omschrijving']; ?>"`. Werkt dat bij een lange tekst? Wat moet je dan aanpassen in je CSS?
