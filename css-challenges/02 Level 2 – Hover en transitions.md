# ✨ Level 2 – Hover en transitions

**Tijd:** ± 1,5 uur · **Max XP:** 80
**Je leert:** `transition`, `transform`, `box-shadow`, `overflow: hidden`

Je knop wordt al donkerder met `:hover`. Maar dat gaat in één klap. Met een **transition** laat je de verandering soepel verlopen. Met **transform** kun je iets verschuiven, groter maken of draaien. Samen maken ze je webshop levendig.

---

## Eerst even: transition en transform

```css
.knop {
    background-color: #d9480f;
    transition: background-color 0.3s;   /* verandering duurt 0,3 seconde */
}

.knop:hover {
    background-color: #b33c0c;
}
```

Zet de `transition` op het **gewone** element, niet op `:hover`. Dan gaat het soepel heen én terug.

| Transform | Wat het doet |
| --- | --- |
| `transform: translateY(-8px);` | 8 pixels omhoog schuiven |
| `transform: scale(1.1);` | 10% groter maken |
| `transform: rotate(5deg);` | 5 graden draaien |
| `transform: translateY(-8px) scale(1.05);` | meerdere tegelijk |

Wil je dat meerdere dingen een transition krijgen? Gebruik `transition: all 0.3s;` of noem ze op met een komma: `transition: transform 0.3s, box-shadow 0.3s;`.

---

## Challenge 2.1 – Zwevende kaarten 🌶️ (10 XP)

Als je met de muis over een productkaart gaat, komt hij een stukje omhoog en krijgt hij een schaduw. Alsof hij van de pagina af zweeft.

- [ ] Geef `.product` een `transition` voor `transform` en `box-shadow`.
- [ ] Maak een regel `.product:hover` met `translateY(-8px)` en een `box-shadow`.
- [ ] Probeer verschillende tijden: 0.1s, 0.3s, 1s. Welke voelt het best?

> 💡 Een mooie schaduw: `box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);`

---

## Challenge 2.2 – Zoom in op de foto 🌶️ (10 XP)

Als je over de kaart gaat, zoomt de **foto** een beetje in. Maar de foto mag niet buiten zijn vak komen.

- [ ] Zet de `<img>` in de kaart in een eigen `<div class="foto">`.
- [ ] Geef `.foto` de eigenschap `overflow: hidden;` en `border-radius: 4px;`.
- [ ] Laat de foto bij `.product:hover .foto img` schalen naar 1.1, met een transition.

> 🧠 `.product:hover .foto img` lees je als: *de img in .foto, als de muis boven .product hangt.* Je kunt dus iets veranderen aan een kind als je over de ouder hovert.

> 🐘 Gebruik je PHP met `foreach`? Dan pas je dit maar één keer aan in je loop, en hebben alle producten het.

---

## Challenge 2.3 – Een knop met karakter 🌶️🌶️ (20 XP)

Een saaie knop is zo 2010. Kies **twee** van de vier knop-stijlen hieronder en maak ze. Gebruik er één voor **Bekijk** en één voor **Bestellen**.

1. **De duwknop** – bij `:hover` komt de knop omhoog, bij `:active` (klikken!) gaat hij omlaag, alsof je hem indrukt.
2. **De vulknop** – de knop heeft alleen een rand en is van binnen leeg. Bij hover loopt de kleur er van links naar rechts in.
3. **De pijlknop** – na de tekst staat een pijl `→` die bij hover een stukje naar rechts schuift.
4. **De gloeiknop** – bij hover krijgt de knop een gekleurde gloed om zich heen (een `box-shadow` in je eigen kleur, zonder verschuiving).

> 💡 **Vulknop:** gebruik een `background: linear-gradient(to right, oranje 50%, transparent 50%);` met `background-size: 200% 100%;` en `background-position: right;`. Bij hover zet je `background-position: left;`. Zet een transition op `background-position`.

> 💡 **Pijlknop:** zet de pijl in een `<span>` in de link. Een `<span>` is inline: geef hem `display: inline-block;`, anders werkt `transform` niet.

---

## Challenge 2.4 – Menu met schuivende streep 🌶️🌶️ (20 XP)

Bij hover op een menu-item groeit er een streepje onder de link, van het midden naar buiten.

- [ ] Geef `#menu a` een `background-image` die een lijntje is:

```css
#menu a {
    color: #ffffff;
    text-decoration: none;
    padding-bottom: 4px;
    background-image: linear-gradient(#ffffff, #ffffff);
    background-repeat: no-repeat;
    background-position: center bottom;
    background-size: 0% 2px;            /* streep: 0% breed, 2px hoog */
    transition: background-size 0.3s;
}
```

- [ ] Maak zelf de `:hover`-regel die de streep 100% breed maakt.
- [ ] Laat de streep van **links** groeien in plaats van uit het midden. Welke regel pas je aan?

---

## Challenge 2.5 – Draai de kaart om 🌶️🌶️🌶️ (20 XP)

Als je over een kaart gaat, draait hij om als een speelkaart. Op de achterkant staat een korte omschrijving en de knop.

Gebruik deze HTML voor één product (later kun je het in je PHP-loop zetten):

```html
<div class="flip">
    <div class="flip-binnen">
        <div class="voorkant">
            <img src="images/airmax90.jpg" alt="Nike Air Max 90">
            <h3>Nike Air Max 90</h3>
        </div>
        <div class="achterkant">
            <p>Een klassieker uit 1990 met zichtbare Air-demping.</p>
            <p class="prijs">&euro; 149,99</p>
            <a href="detail.php?id=1" class="knop">Bekijk</a>
        </div>
    </div>
</div>
```

Wat je nodig hebt:

| Eigenschap | Waar | Waarom |
| --- | --- | --- |
| `perspective: 1000px;` | `.flip` | Geeft diepte, zodat het draaien 3D lijkt |
| `transform-style: preserve-3d;` | `.flip-binnen` | De kinderen blijven in 3D |
| `transition: transform 0.6s;` | `.flip-binnen` | Soepel draaien |
| `transform: rotateY(180deg);` | `.flip:hover .flip-binnen` | Draait om |
| `backface-visibility: hidden;` | `.voorkant`, `.achterkant` | Je ziet de achterkant van een vlak niet |
| `transform: rotateY(180deg);` | `.achterkant` | Ligt al omgedraaid klaar |

- [ ] De voor- en achterkant liggen precies **op elkaar**. Gebruik `position: relative;` op `.flip-binnen` en `position: absolute;` plus `inset: 0;` op beide kanten. Geef `.flip` een vaste hoogte.

> 🔎 Lukt het niet? Zoek op "CSS flip card" op w3schools. Vergelijk hun code met die van jou: wat is het verschil?
