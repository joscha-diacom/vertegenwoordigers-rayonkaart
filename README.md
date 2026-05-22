# Vertegenwoordigers Rayonkaart (WordPress)

Deze repository bevat een eenvoudige WordPress plugin die een interactieve kaart van Nederland toont met regio's en contactgegevens van vertegenwoordigers.

## Snel previewen (zonder WordPress)

Als je eerst visueel wilt kijken hoe het eruitziet:

1. Start in deze map een simpele webserver:

```bash
python3 -m http.server 8080
```

2. Open daarna:

```text
http://localhost:8080/preview.html
```

Zo kun je meteen klikken op de regio's en de layout beoordelen.

## Installatie in WordPress

1. Kopieer de map `wordpress-plugin/vertegenwoordigers-rayonkaart` naar `wp-content/plugins/`.
2. Activeer de plugin in WordPress onder **Plugins**.
3. Maak of bewerk een pagina en plaats de shortcode:

```text
[vertegenwoordigers_kaart]
```

4. Bekijk de pagina via **Voorbeeld** of publiceer en open de pagina-url.

## Vertegenwoordigers aanpassen

Open:

- `wordpress-plugin/vertegenwoordigers-rayonkaart/vertegenwoordigers-rayonkaart.php`

Zoek de array `$regios` en vervang daar de namen, e-mailadressen, telefoonnummers en werkgebieden.

## Wat deze plugin doet

- Toont een nette, responsieve pagina-sectie met kaart.
- Kaart bevat 4 regio's (Noord, Oost, West, Zuid).
- Klik op regio om de juiste vertegenwoordiger te tonen.
- Ondersteunt toetsenbordnavigatie (Enter/Spatie).
