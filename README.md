# Pesten (OOP)

Een digitale versie van het kaartspel Pesten, gemaakt als schoolopdracht met PHP, HTML en CSS. De code is objectgeoriënteerd (OOP) opgebouwd.

## Starten met XAMPP of WAMP

**XAMPP**

1. Zet de projectmap in `C:\xampp\htdocs\pesten`.
2. Open het XAMPP Control Panel en klik bij **Apache** op **Start**.
3. Ga in je browser naar `http://localhost/pesten`.

**WAMP**

1. Zet de projectmap in `C:\wamp64\www\pesten`.
2. Start WampServer en wacht tot het icoon groen is.
3. Ga in je browser naar `http://localhost/pesten`.

## Zo speel je

- Er wordt gespeeld met 52 kaarten en 2 jokers, met maximaal 4 spelers.
- Iedere speler krijgt om de beurt een kaart, tot iedereen er 7 heeft.
- De bovenste kaart van het deck wordt omgedraaid en start de aflegstapel.
- Alleen de speler die aan de beurt is, ziet zijn eigen kaarten.
- Klik op een kaart met dezelfde **waarde** of hetzelfde **teken** om die op te leggen.
- Kun je niet, dan pak je een kaart van het deck.
- Bij minder dan 3 kaarten in het deck gaat de aflegstapel (behalve de bovenste kaart) terug in het deck en wordt er geschud.
- Wie als eerste geen kaarten meer heeft, wint.
- Je mag niet eindigen met een pestkaart. Doe je dat toch, dan pak je 2 kaarten.

## Pestkaarten

| Kaart | Effect |
|---|---|
| 2 | De volgende speler pakt 2 kaarten. |
| 8 | De volgende speler slaat een beurt over. |
| 10 | Iedereen geeft een kaart door naar rechts. De computer kiest welke. |
| Boer (J) | Mag overal op. Er wordt verder gespeeld met het teken van de boer. |
| Heer (K) | Je speelt nog een kaart met dezelfde waarde of hetzelfde teken. Kun je niet, dan pak je 1 kaart. |
| Aas (A) | De speelrichting draait om. |
| Joker | Mag overal op. De volgende speler pakt 5 kaarten en daarna mag elke kaart worden opgelegd. |
