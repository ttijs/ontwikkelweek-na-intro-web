# 🎮 Level 7 – Bouw je eigen CSS-spel

**Tijd:** ± 1,5 uur · **Max XP:** 70
**Je leert:** alles uit de vorige levels combineren, `:checked` als "geheugen", `counter()`

Spelletjes maak je normaal met JavaScript. Maar met een paar slimme CSS-trucs kom je verrassend ver. In dit level bouw je een spelletje dat je in je webshop stopt, bijvoorbeeld op een pagina `spel.php` of als verrassing op de bedankpagina.

> 🎯 Je hoeft maar **één** van de drie spellen te maken om level 7 te halen. Ben je snel? Doe er meer.

---

## Challenge 7.1 – Kraskaart met kortingscode 🌶️🌶️ (20 XP)

Bezoekers "krassen" over een grijs vlak en ontdekken een kortingscode.

**Het idee:** de kortingscode ligt **onder** een grijs vlak. Bij hover wordt het grijze vlak doorzichtig.

```html
<div class="kraskaart">
    <p class="code">🎉 CSS10 = 10% korting!</p>
    <div class="kraslaag">Kras hier met je muis</div>
</div>
```

- [ ] Zet `.kraskaart` op `position: relative;` en geef hem een vaste maat (bijvoorbeeld 300 × 120 px).
- [ ] Laat `.kraslaag` met `position: absolute; inset: 0;` precies over de code heen liggen. Geef hem een zilveren gradient, zoals `linear-gradient(135deg, #bbb, #eee, #999)`.
- [ ] Bij hover over de kraskaart verdwijnt de kraslaag **langzaam** (transition van 2 seconden). Haal je de muis weg voordat hij helemaal weg is? Dan komt hij terug!
- [ ] **Moeilijker:** laat de kraslaag maar één keer verdwijnen en daarna weg blijven. Gebruik daarvoor een `transition-delay` op de terugweg die heel lang is (bijvoorbeeld `999s`). Hoe zet je een andere transition voor heen en terug? (Tip: zet een andere `transition` bij `:hover` dan bij de gewone regel.)

---

## Challenge 7.2 – Vang de sneaker 🌶️🌶️ (20 XP)

Een productfoto (of emoji) vliegt kriskras over het scherm. Klik erop en je wint!

```html
<div class="speelveld">
    <a href="#gewonnen" class="vangmij">👟</a>
</div>

<div id="gewonnen">
    <h2>🏆 Gevangen! Je krijgt gratis verzending.</h2>
</div>
```

- [ ] Geef `.speelveld` een vaste maat, een rand en `position: relative; overflow: hidden;`.
- [ ] Maak een `@keyframes rondvliegen` met minstens 5 stappen, waarin `.vangmij` met `top` en `left` naar verschillende plekken in het veld gaat. Maak hem snel (bijvoorbeeld 3 seconden) en `infinite`.
- [ ] Maak het vangen iets makkelijker: bij hover over `.vangmij` stopt hij heel even (`animation-play-state: paused;`). Of juist gemeen: hij wordt kleiner (`transform: scale(0.5);`).
- [ ] **Gewonnen-scherm:** verstop `#gewonnen` met `display: none;`. Laat het zien met de selector `#gewonnen:target`. `:target` is waar als het id in de adresbalk staat (na de `#`). Klik je op de link, dan wordt de adresbalk `...#gewonnen`.
- [ ] Laat het gewonnen-scherm binnenkomen met een animatie uit level 4.

> 🧠 **Moeilijkheid instellen:** maak drie links bovenaan: *Makkelijk*, *Normaal*, *Moeilijk*. Elk heeft een eigen speelveld met een andere snelheid. Of: gebruik drie radiobuttons en `:checked ~` (zie challenge 5.4) om de `animation-duration` te veranderen.

---

## Challenge 7.3 – Lichtschakelaar-puzzel 🌶️🌶️🌶️ (30 XP)

Een logische puzzel: je hebt **9 lampjes** in een raster van 3 × 3. Klik op een lampje om het aan of uit te zetten. Zet ze **allemaal aan** en je hebt gewonnen. CSS telt zelf mee hoeveel er aan staan!

**De HTML:** 9 checkboxen met elk een label (de lampjes), en een teller.

```html
<div class="puzzel">
    <input type="checkbox" id="l1"><label for="l1"></label>
    <input type="checkbox" id="l2"><label for="l2"></label>
    <input type="checkbox" id="l3"><label for="l3"></label>
    <!-- ...tot en met l9 -->

    <p class="score"></p>
    <p class="gewonnen">💡 Alle lampjes aan! Code: LICHT15</p>
</div>
```

**Stap 1 – de lampjes**

- [ ] Verstop de checkboxen met `position: absolute; opacity: 0;`. **Niet** met `display: none;`: een element dat niet getoond wordt, telt de counter in stap 2 niet mee!
- [ ] Zet de labels in een grid van 3 × 3 (zie level 5). Maak ze rond, 60 × 60 px, donkergrijs. Geef `.score` en `.gewonnen` de regel `grid-column: 1 / -1;`, dan nemen ze de hele breedte onder het raster.
- [ ] Een label **na** een aangevinkte checkbox wordt geel en krijgt een gloed. Tip: `input:checked + label`. De `+` betekent: het element dat **direct** erna komt.

**Stap 2 – CSS telt mee** met een `counter`:

```css
.puzzel {
    counter-reset: lampjes;          /* teller op 0 */
}

.puzzel input:checked {
    counter-increment: lampjes;      /* +1 voor elk aangevinkt vakje */
}

.score::after {
    content: "Lampjes aan: " counter(lampjes) " / 9";
}
```

- [ ] Zorg dat de score **onder** het raster staat. Let op: een `counter` werkt alleen als de `.score` in de HTML **na** de checkboxen komt.

**Stap 3 – gewonnen**

- [ ] Verstop `.gewonnen`. Laat hem alleen zien als **alle 9** checkboxen aan staan. De selector is lang, maar het werkt:

```css
#l1:checked ~ #l2:checked ~ #l3:checked ~ #l4:checked ~ #l5:checked ~
#l6:checked ~ #l7:checked ~ #l8:checked ~ #l9:checked ~ .gewonnen {
    display: block;
}
```

- [ ] **Extra moeilijk (voor de echte puzzelaar):** in het échte spel "Lights Out" gaan ook de buren van een lampje om als je klikt. Dat kan niet met alleen CSS. Kun je uitleggen waarom niet? Schrijf je antwoord als commentaar in je CSS. (Hier heb je later JavaScript voor nodig.)
