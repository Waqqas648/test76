# A-Construction 2024 website (statisk)

Denne mappe indeholder en komplet, statisk hjemmeside inkl.:
- Forside + undersider (ydelser, totalentreprise, cases, om os, kontakt)
- SEO meta (title/description) + robots.txt + sitemap.xml
- Privatlivs- og cookiepolitik
- Kontaktformular med PHP-handler (api/contact.php)

## Struktur
- index.html
- ydelser/*.html
- cases/*.html
- assets/css/styles.css
- assets/js/main.js
- assets/img/*

## Kontaktformular
Kontaktformularen på `kontakt.html` sender til `api/contact.php`.

**Krav:** Webhotel/hosting med PHP (f.eks. Simply, one.com, etc.).
Hvis jeres hosting ikke understøtter PHP, kan den nemt ændres til:
- Netlify Forms, eller
- en serverless funktion (Vercel/Cloudflare)

## Billeder / logo
Logo ligger som `assets/img/logo.svg`. Hero-billedet er `assets/img/hero-house.png`.

## Domæne
Sitemap/robots er sat til https://www.a-construction2024.dk/
Hvis domænet ændres, opdater `sitemap.xml` og `robots.txt`.

—
Genereret: 2026-02-11
