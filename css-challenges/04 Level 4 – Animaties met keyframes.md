# 🎬 Level 4 – Animaties met @keyframes

**Tijd:** ± 2 uur · **Max XP:** 100
**Je leert:** `@keyframes`, `animation`, `animation-delay`, `:nth-child`, `position: absolute`

Een transition gebeurt alleen als er iets verandert, zoals bij hover. Een **animatie** kan vanzelf starten, herhalen en uit meerdere stappen bestaan.

---

## Eerst even: hoe werkt een animatie?

Een animatie maak je in twee delen.

**1. Je beschrijft de beweging** met `@keyframes` en een zelfbedachte naam:

```css
@keyframes stuiteren {
    0%   { transform: translateY(0); }
    50%  { transform: translateY(-20px); }
    100% { transform: translateY(0); }
}
```

**2. Je plakt de beweging op een element:**

```css
.logo {
    animation: stuiteren 1s ease-in-out infinite;
}
```

| Deel | Betekenis |
| --- | --- |
| `stuiteren` | de naam van je `@keyframes` |
| `1s` | één keer duurt 1 seconde |
| `ease-in-out` | langzaam beginnen en langzaam stoppen |
| `infinite` | blijft herhalen (of een getal, zoals `3`) |

> 🎮 **Speeltuin:** open https://animista.net en klik door de animaties heen. Je kunt de code kopiëren, maar kijk wel of je snapt wat er staat. In je oplevergesprek moet je het kunnen uitleggen!

---

## Challenge 4.1 – Fade-in bij het laden 🌶️ (10 XP)

Als de pagina opent, komen de productkaarten één voor één omhoog-zweven en verschijnen ze.

- [ ] Maak een `@keyframes verschijnen` die gaat van `opacity: 0; transform: translateY(30px);` naar `opacity: 1; transform: translateY(0);`.
- [ ] Geef `.product` de animatie: `animation: verschijnen 0.6s ease-out backwards;`
- [ ] Nu komen ze allemaal tegelijk. Laat ze **na elkaar** komen met `animation-delay` en `:nth-child`:

```css
.product:nth-child(2) { animation-delay: 0.1s; }
.product:nth-child(3) { animation-delay: 0.2s; }
/* ...enzovoort */
```

> 🧠 `backwards` zorgt dat de kaart al onzichtbaar is tijdens het wachten (de delay). Probeer het eens zonder: wat zie je?

> ⚠️ Gebruik hier **niet** `forwards` of `both`. Die houden na de animatie de `transform` vast, en dan werkt het zweven uit challenge 2.1 niet meer.

---

## Challenge 4.2 – Knipperende SALE-badge 🌶️🌶️ (20 XP)

Zet een opvallend label linksboven op een productkaart, bijvoorbeeld **SALE**, **-20%** of **HOT**.

```html
<div class="product">
    <span class="badge">SALE</span>
    <img src="images/airmax90.jpg" alt="Nike Air Max 90">
    ...
</div>
```

- [ ] Geef `.product` de regel `position: relative;`.
- [ ] Geef `.badge` de regel `position: absolute;` met `top: 10px;` en `left: 10px;`. Nu "zweeft" de badge in de hoek van de kaart.
- [ ] Maak de badge mooi: felle kleur, witte tekst, vet, kleine letters met `text-transform: uppercase;`, ronde hoeken.
- [ ] Maak een animatie `pulseren` die de badge iets groter en weer kleiner maakt (`scale(1)` → `scale(1.15)` → `scale(1)`). Laat hem eindeloos herhalen.
- [ ] **Extra:** draai de badge een beetje schuin, als een sticker (`rotate(-10deg)`). Let op: als je ook `scale` animeert, moet de `rotate` in elke stap van de animatie staan!

> 🧠 **position: absolute** zet een element op een vaste plek binnen de dichtstbijzijnde ouder met `position: relative`. Vergeet je die `relative`, dan vliegt je badge naar de hoek van de hele pagina.

---

## Challenge 4.3 – Lopende bannertekst 🌶️🌶️ (20 XP)

Bovenaan je webshop loopt een tekst van rechts naar links, zoals op een station: *🚚 Gratis verzending vanaf € 50 · ⭐ Nieuwe collectie binnen · 🎁 Gebruik code CSS10 voor 10% korting*

```html
<div class="banner">
    <p>🚚 Gratis verzending vanaf &euro; 50 · ⭐ Nieuwe collectie binnen · 🎁 Code CSS10 = 10% korting</p>
</div>
```

- [ ] Geef `.banner` een achtergrondkleur en `overflow: hidden;` (wat buiten de banner valt, zie je niet).
- [ ] Geef de `<p>` de regels `white-space: nowrap;` (alles op één regel) en `display: inline-block;`.
- [ ] Maak een animatie die de tekst laat bewegen van `translateX(100vw)` naar `translateX(-100%)`. Laat hem eindeloos herhalen, met `linear` zodat de snelheid gelijk blijft.
- [ ] **Extra:** als je met de muis over de banner gaat, stopt de tekst. Zoek op wat `animation-play-state: paused;` doet.

> 🧠 `100vw` is de hele breedte van het scherm (viewport width). `-100%` bij `translateX` is de breedte van het element zelf.

---

## Challenge 4.4 – Wiebelende winkelwagen 🌶️🌶️ (20 XP)

Zet een winkelwagen-icoon 🛒 rechts in je menu, met een rond bolletje met een getal erop (bijvoorbeeld 3). Elke paar seconden wiebelt de winkelwagen even om je aandacht te trekken.

- [ ] Zet de winkelwagen in je menu als laatste `<li>`. Het bolletje is een `<span class="aantal">3</span>` met `position: absolute;` rechtsboven.
- [ ] Maak een animatie `wiebelen` met `rotate`. Tip: laat hem in de **eerste 20%** wiebelen en de rest van de tijd stilstaan:

```css
@keyframes wiebelen {
    0%   { transform: rotate(0); }
    5%   { transform: rotate(15deg); }
    10%  { transform: rotate(-15deg); }
    15%  { transform: rotate(10deg); }
    20%  { transform: rotate(0); }
    100% { transform: rotate(0); }
}
```

- [ ] Geef de animatie een duur van 3 seconden en laat hem herhalen. Hij wiebelt nu ongeveer een halve seconde en is dan 2,5 seconde stil.

> 🐘 **PHP-bonus:** het getal hoeft niet vast te zijn. Zet in je header `<?php $aantal = 3; ?>` en echo het in het bolletje. Kun je ervoor zorgen dat het bolletje niet getoond wordt als `$aantal` 0 is? (Hint: `if`)

---

## Challenge 4.5 – Feest op de bedankpagina 🌶️🌶️🌶️ (30 XP)

Iemand heeft net iets besteld! Dat verdient een feestje. Maak op `bedankt.php` een confetti-regen van alleen HTML en CSS.

**Stap 1 – de snippers.** Zet onder je bedankt-tekst:

```html
<div class="confetti">
    <span></span><span></span><span></span><span></span><span></span>
    <span></span><span></span><span></span><span></span><span></span>
</div>
```

**Stap 2 – de container.** `.confetti` ligt over de hele pagina heen, maar je kunt er doorheen klikken:

```css
.confetti {
    position: fixed;
    inset: 0;               /* top, right, bottom en left op 0 */
    pointer-events: none;   /* klikken gaat er dwars doorheen */
    overflow: hidden;
}
```

**Stap 3 – zelf doen:**

- [ ] Geef `.confetti span` een `position: absolute;`, `top: -20px;`, een breedte van 10px en een hoogte van 20px.
- [ ] Maak een animatie `vallen` die een snipper van boven naar beneden laat vallen (`translateY(110vh)`) en tegelijk laat draaien (`rotate(720deg)`).
- [ ] Geef elke snipper met `:nth-child` een **eigen** `left`, kleur, `animation-duration` en `animation-delay`. Zo valt niet alles tegelijk en op dezelfde plek.

> 🐘 **PHP-bonus:** typ niet 10 keer `<span></span>`, maar laat PHP er 50 maken met een `for`-loop. Met `rand(0, 100)` kun je in PHP een willekeurige `left` in een `style`-attribuut zetten. Dan ziet de confetti er elke keer anders uit!

> ♿ **Netjes doen:** sommige mensen worden misselijk van veel beweging. Ze kunnen in hun besturingssysteem "minder beweging" aanzetten. Respecteer dat door onderaan je CSS dit te zetten:

```css
/* Geen animaties voor wie minder beweging wil */
@media (prefers-reduced-motion: reduce) {
    * {
        animation: none !important;
        transition: none !important;
    }
}
```
