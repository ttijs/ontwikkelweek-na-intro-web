# 🕹️ Level 1 – Opwarmen met CSS-spelletjes

**Tijd:** ± 1,5 uur · **Max XP:** 70
**Je leert:** selectors die je nog niet kent, flexbox opfrissen, kennismaken met CSS Grid

Je hebt Flexbox Froggy al gespeeld. Er zijn nog veel meer spelletjes waarmee je CSS oefent zonder dat het voelt als huiswerk. Daar begin je mee.

---

## Challenge 1.1 – CSS Diner 🌶️ (10 XP)

In CSS Diner moet je met een selector precies de juiste borden en hapjes van tafel pakken. Zo leer je selectors die je straks nodig hebt, zoals `:first-child` en `:nth-child`.

**Link:** https://flukeout.github.io

- [ ] Haal minstens **level 14**.
- [ ] Schrijf de 3 selectors op die je nog niet kende, met in eigen woorden wat ze doen.

> 💡 Bovenaan elk level staat rechts een uitleg. Lees die eerst.

---

## Challenge 1.2 – Flexbox Defense 🌶️🌶️ (20 XP)

Een tower-defense-spel: je zet torens op de goede plek met flexbox-eigenschappen. Hier zie je of je `justify-content` en `align-items` echt snapt.

**Link:** http://www.flexboxdefense.com

- [ ] Haal minstens **wave 8**.
- [ ] Welke eigenschap gebruikte je in wave 6 die je nog niet kende? Probeer hem uit in je webshop.

---

## Challenge 1.3 – Grid Garden 🌶️🌶️ (20 XP)

Flexbox is handig voor een rij. Voor een **raster** (rijen én kolommen) is er CSS Grid. In Grid Garden geef je je wortelbedjes water met grid-eigenschappen. Dit heb je nodig in level 5.

**Link:** https://cssgridgarden.com/#nl (het spel is ook in het Nederlands)

- [ ] Haal minstens **level 12**.
- [ ] Leg aan je buurman uit wat `grid-column: 1 / 3;` doet.

---

## Challenge 1.4 – Speedrun: kopieer de kaart 🌶️🌶️ (20 XP)

Tijd voor een wedstrijd. Hieronder staat een plaatje van een productkaart in woorden. Bouw hem zo snel mogelijk na in een **nieuw bestand** `speedrun.html` met de CSS in een `<style>`-blok.

De kaart:

- is 300px breed en heeft een witte achtergrond;
- heeft hoeken met een afronding van 16px;
- heeft een zachte schaduw: `box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);`
- bovenaan staat een foto van 180px hoog die de hele breedte vult (gebruik `object-fit`);
- daaronder de productnaam in het **midden**, vet;
- de prijs staat **links** en een ronde knop met een `+` staat **rechts** op dezelfde regel (flexbox!);
- de ronde knop is 40 bij 40 pixels en de `+` staat precies in het midden.

**Speedrun-regels:**

1. De docent zet een timer op 15 minuten.
2. Klaar? Steek je hand op. De docent of een medestudent controleert de punten hierboven.
3. De snelste drie krijgen een eervolle vermelding (en iedereen die het in 15 minuten haalt krijgt de XP).

> 💡 Een rond element maak je met `border-radius: 50%;`. Iets in het midden van een blok zet je met `display: flex; justify-content: center; align-items: center;`.

> 🧠 **Nieuw:** `box-shadow` heeft vier waarden: naar rechts, naar beneden, vervaging, kleur. `rgba(0, 0, 0, 0.15)` is zwart met 15% zichtbaarheid. Speel ermee!
