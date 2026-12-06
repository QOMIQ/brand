# QOMIQ: značka

Loga, barvy a písmo QOMIQ na jednom místě, podklady pro sociální sítě
a Filament téma pro adminy projektů (náš superadmin i admin pro klienty).

```
assets/logo/qq/     značka QQ, wordmark QOMIQ, limetková dlaždice, 3D chrom render a smyčka (aktuální vzhled, i Filament)
assets/logo/        qomiq-symbol.svg, qomiq-wordmark.svg, favicon.svg (staré logo, jen kvůli zpětné kompatibilitě)
assets/social/      LinkedIn bannery, profilovky, šablony příspěvků (SVG + PNG)
assets/tisk/        vizitky (SVG + PDF do tiskárny + PNG náhled)
assets/email/       e-mailový podpis (HTML pro Daniela a Šimona, limetková dlaždice)
assets/fonts/       Krona One, Montserrat (woff2, OFL) pro export šablon
render-social.bat   export SVG → PNG / PDF (scripts/render-social.mjs)
render-story.bat    story video z SVG (scripts/render-story.mjs, potřebuje ffmpeg)
tokens.css          barvy, písmo, zaoblení, pohyb pro Filament (světlý + tmavý režim)
resources/css/      filament.css: téma pro Filament 4
resources/views/    logo v hlavičce, QOMIQ credit
src/                QomiqBrand (Filament plugin), Palette, Logo
```

## Dokumentace

- [docs/znacka.md](docs/znacka.md): vzhled značky („chrome on black“): barvy,
  písmo, logo, co je ještě ve starém vzhledu, logo ve Filamentu
- [docs/socialni-site.md](docs/socialni-site.md): bannery, profilovky, šablony
  příspěvků, story video, jak udělat nový příspěvek a export
- [docs/email-podpis.md](docs/email-podpis.md): e-mailový podpis, jak ho vložit do Gmailu, Apple Mailu a Outlooku
- [docs/vizitky.md](docs/vizitky.md): vizitky, rozměr, spadávka, co říct tiskárně

Zdroj podkladů Filament tématu: [QOMIQ/web](https://github.com/QOMIQ/web) (`app/globals.css`,
`public/Qomiq.svg`, `public/QomiqFULL.svg`). Loga jsou vyčištěné exporty
z CorelDRAW: UTF-8, barva z textu (`currentColor`), ořezaný viewBox.
Písmo Montserrat (OFL) přes Bunny Fonts (EU, bez logování). Soubory
`Mont-*DEMO.otf` z webu nepoužívat, DEMO licence nedovoluje komerční použití.

## Filament admin ve značce QOMIQ

Repo je veřejné (loga a barvy jsou stejně na qomiq.cz, žádná tajemství),
takže Composer ho stáhne v CI, při nasazení i na serveru bez tokenu.

1. **Composer** (`backend/composer.json`):

   ```json
   "repositories": [
       { "type": "vcs", "url": "https://github.com/QOMIQ/brand.git" }
   ],
   "require": {
       "qomiq/brand": "^0.1"
   }
   ```

2. **Téma** `resources/css/filament/admin/theme.css`:

   ```css
   @import '../../../../vendor/filament/filament/resources/css/theme.css';
   @import '../../../../vendor/qomiq/brand/resources/css/filament.css';

   @source '../../../../app/Filament/**/*';
   @source '../../../../resources/views/filament/**/*';
   ```

   a přidat ho do `input` ve `vite.config` (vedle `resources/js/app.tsx`).

3. **Panel:**

   ```php
   use Qomiq\Brand\QomiqBrand;

   $panel
       ->plugin(QomiqBrand::make())                          // náš admin: slovní značka QOMIQ
       // ->plugin(QomiqBrand::make()->client(fn () => …))  // admin klienta: symbol + název klienta
       ->viteTheme('resources/css/filament/admin/theme.css');
   ```

Plugin nastaví barvy (monochrom, `primary` = inkoust), písmo, logo pro
světlý i tmavý režim (značka QQ / wordmark QOMIQ z `assets/logo/qq`),
favicon (limetková dlaždice QQ) a QOMIQ credit v patičce i na přihlášení.
Přepíše i výchozí vzhled jiného panelu (Lunar).

## Vývoj

```
composer install
vendor/bin/pest
vendor/bin/phpstan analyse
vendor/bin/pint
```

Vzhled se kontroluje v reálném adminu (třeba e-shop), balíček připojený
přes Composer `path` repository. Změna = PR, squash merge, nový tag
(`v0.x.y`), v projektech `composer update qomiq/brand`.
