# 🎨 Pimp je webshop – CSS Challenges

Je hebt in 4 weken een werkende webshop gebouwd: een overzicht met productkaarten, een detailpagina, een bestelformulier en een bedankpagina. Hij werkt. Maar is hij ook **leuk**?

In deze lessenserie maak je van je webshop iets waar je trots op bent. Knoppen die reageren, kaarten die zweven, een sale-badge die knippert, een menu dat op je telefoon openklapt en een dark mode. Tussendoor speel je CSS-spelletjes en bouw je er zelf een.

**Duur:** ± 13 uur, verdeeld over 8 levels en een eindbaas
**Voor wie:** eerstejaars Software Developer, na de module Webdevelopment
**Wat je nodig hebt:** je eigen `mijn_webshop` (met Docker voor de PHP-challenges), VS Code, een browser met DevTools (F12)

---

## Zo werkt het

Elk level bevat een paar **challenges**. Elke challenge levert **XP** (punten) op. Hoe moeilijker, hoe meer XP.

| Niveau | Betekent | XP |
| --- | --- | --- |
| 🌶️ | Iedereen kan dit, met de stappen erbij | 10 XP |
| 🌶️🌶️ | Je moet zelf even puzzelen of iets opzoeken | 20 XP |
| 🌶️🌶️🌶️ | Uitdaging voor wie sneller gaat | 30 XP |

- Je hoeft **niet** alle challenges te doen. Doe in elk level minstens de 🌶️-challenges.
- Heb je een challenge af? Laat hem zien aan de docent of een medestudent en **commit** hem op GitHub met een duidelijke boodschap, bijvoorbeeld `Challenge 2.3: knop met ripple-effect`.
- Houd je XP bij in de **XP-tracker** onderaan deze pagina.

> 💡 **Gouden regel:** Werk in je eigen `mijn_webshop`. Is je CSS-bestand flink gegroeid? Zet dan bij elke challenge een commentaarregel, zoals `/* === Challenge 2.1 – zwevende kaarten === */`. Zo kun je in het oplevergesprek precies laten zien wat je hebt gedaan.

> ⚠️ **Gaat er iets mis?** Je werk staat op GitHub. Met `git checkout -- css/style.css` zet je je CSS terug naar je laatste commit. Commit dus vaak!

---

## De levels

| Level | Onderwerp | Tijd | Max XP |
| --- | --- | --- | --- |
| 1 | 🕹️ Opwarmen met CSS-spelletjes | 1,5 uur | 70 |
| 2 | ✨ Hover en transitions | 1,5 uur | 80 |
| 3 | 🌈 Kleur, lettertypes en dark mode | 1,5 uur | 80 |
| 4 | 🎬 Animaties met @keyframes | 2 uur | 100 |
| 5 | 📱 Grid en responsive | 2 uur | 80 |
| 6 | 🧩 Pseudo-elementen en een mooi formulier | 1,5 uur | 80 |
| 7 | 🎮 Bouw je eigen CSS-spel | 1,5 uur | 70 |
| 8 | 🐘 PHP + CSS: slimme webshop | 1,5 uur | 90 |
| 🏆 | Eindbaas: de Webshop Makeover Show | 1 uur | 50 |

**Totaal: ± 14 uur, maximaal 700 XP**

---

## Rangen

| XP | Rang |
| --- | --- |
| 0 – 149 | 🥚 CSS Kuiken |
| 150 – 299 | 🐣 Selector Scout |
| 300 – 449 | 🦊 Flexbox Vos |
| 450 – 599 | 🦉 Animatie Uil |
| 600+ | 🐉 CSS Draak |

---

## Wat je al kent (en wat nieuw is)

Je kent al: kleuren, lettertypes, margin en padding, `id` en `class`, flexbox (`justify-content`, `align-items`, `gap`, `flex-wrap`), `border-radius`, `object-fit`, `:hover` en `box-sizing`.

Nieuw in deze lessenserie:

- `transition`, `transform` en `box-shadow`
- CSS-variabelen (`--kleur`) en `linear-gradient`
- Google Fonts
- `@keyframes` en `animation`
- CSS Grid en media queries
- `::before`, `::after`, `:focus`, `:invalid`, `:checked`, `:nth-child`
- een beetje extra PHP: een class toevoegen op basis van gegevens uit je database

---

## XP-tracker

Vink af wat je gedaan hebt en tel je XP op. Werk je liever op papier? Print dan de **XP-tracker als PDF** (één A4) en laat de docent of een medestudent een paraaf zetten bij elke challenge.

📎 [XP-tracker – Pimp je webshop.pdf](XP-tracker-Pimp-je-webshop.pdf)

**Level 1 – Opwarmen**
- [ ] 1.1 CSS Diner (10)
- [ ] 1.2 Flexbox Defense (20)
- [ ] 1.3 Grid Garden (20)
- [ ] 1.4 Speedrun: kopieer de kaart (20)

**Level 2 – Hover en transitions**
- [ ] 2.1 Zwevende kaarten (10)
- [ ] 2.2 Zoom in op de foto (10)
- [ ] 2.3 Een knop met karakter (20)
- [ ] 2.4 Menu met schuivende streep (20)
- [ ] 2.5 Draai de kaart om (20)

**Level 3 – Kleur en dark mode**
- [ ] 3.1 Je palet in variabelen (10)
- [ ] 3.2 Een eigen lettertype (10)
- [ ] 3.3 Gradient-header (20)
- [ ] 3.4 Dark mode (20)
- [ ] 3.5 Glas-effect (20)

**Level 4 – Animaties**
- [ ] 4.1 Fade-in bij het laden (10)
- [ ] 4.2 Knipperende SALE-badge (20)
- [ ] 4.3 Lopende bannertekst (20)
- [ ] 4.4 Wiebelende winkelwagen (20)
- [ ] 4.5 Feest op de bedankpagina (30)

**Level 5 – Grid en responsive**
- [ ] 5.1 Productkaarten met Grid (10)
- [ ] 5.2 Een uitgelicht product (20)
- [ ] 5.3 Mobielvriendelijk met media queries (20)
- [ ] 5.4 Hamburgermenu zonder JavaScript (30)

**Level 6 – Pseudo-elementen en formulier**
- [ ] 6.1 Iconen met ::before (10)
- [ ] 6.2 Een formulier dat meedenkt (20)
- [ ] 6.3 Je eigen vinkje (20)
- [ ] 6.4 Tooltip bij de prijs (30)

**Level 7 – Bouw je eigen CSS-spel**
- [ ] 7.1 Kraskaart met kortingscode (20)
- [ ] 7.2 Vang de sneaker (20)
- [ ] 7.3 Lichtschakelaar-puzzel (30)

**Level 8 – PHP + CSS**
- [ ] 8.1 Uitverkocht! (20)
- [ ] 8.2 Nieuw binnen (20)
- [ ] 8.3 Sterren-beoordeling (20)
- [ ] 8.4 Filterknoppen met actieve knop (30)

**🏆 Eindbaas**
- [ ] De Webshop Makeover Show (50)

**Mijn totaal:** ___ XP — **Mijn rang:** ___________
