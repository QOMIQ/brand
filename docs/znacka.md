# Vzhled značky („chrome on black“, 11/2026)

Stejný vzhled jako redesign qomiq.cz (repo webu, `docs/design.md`). Platí pro
web, sociální sítě a další materiály ven. Starší „Ocean“ paleta (teal/sky/violet,
aurora gradienty) je zrušená, působila jako generická AI šablona.

## Barvy

| Token  | Hodnota   | Použití |
|--------|-----------|---------|
| bg     | `#050607` | pozadí (černá, ne čistá `#000`) |
| ink    | `#f4f6f5` | text, plochá značka |
| muted  | `#8a918f` | vedlejší text, štítky |
| accent | `#c8ff3d` | acid lime, **jediný** akcent |

- Žádné gradienty, glow ani druhý akcent. Akcent jen v drobnostech: linka pod
  jedním slovem nadpisu, tečka u štítku, tlačítko, dlaždice favicony/profilovky.
- Ztlumená velká čísla: bílá 8–10 % (`rgba(255,255,255,0.08)`), ne obrys.

## Písmo

- **Krona One** (400, jiný řez nemá): nadpisy, `letter-spacing -0.03em`.
  Je široká, nadpisy menší než u Montserratu.
- **Montserrat**: všechno ostatní. Zvýrazněné slovo v nadpisu = Montserrat
  300 kurzíva + limetková linka (na webu `.light-italic.mark`).
- Štítek: Montserrat 600, verzálky, `letter-spacing 0.2em`, barva muted,
  před ním limetková tečka.
- Žádné třetí písmo, žádný monospace. Obě písma jsou OFL (Google Fonts);
  `assets/fonts/` má woff2 pro export šablon.

## Logo

Složka `assets/logo/qq/`:

| Soubor | Co to je |
|--------|----------|
| `qq.svg` | plochá značka QQ, barva `currentColor` |
| `qq-dlazdice.svg` | limetková dlaždice s černým QQ (favicon webu, tah 88 kvůli 16 px) |
| `qomiq.svg` | wordmark QOMIQ, `currentColor` |
| `qq-chrom.png` | 3D chrom render (1280², průhledné pozadí), 1. snímek smyčky z webu |

- Značka = dvě Q (kruh r 204.5, tah 80, krátká šikmá nožička), provlečené
  jako články řetězu: v horním křížení je navrchu levé Q, v dolním pravé.
  Řez v kruhu vespod je maska podél oblouku (80 + 2 × 24 mezera).
- Wordmark není písmo, je nakreslený z geometrie značky: O = stejný kruh,
  M a I mají stejný tah (80 z 490).
- Chrom render vzniká v Blenderu (`frontend/design/qomiq-logo.blend` v repu
  webu). Nový render = nahradit `qq-chrom.png` a přegenerovat PNG
  (`docs/socialni-site.md`).

## Logo ve Filament adminu

`assets/logo/qomiq-symbol.svg` (QQ), `qomiq-wordmark.svg` (QOMIQ) a
`favicon.svg` mají novou značku, stejnou jako `assets/logo/qq/`, jen
upravenou pro plugin: `currentColor`, popisek pro čtečky, masky s id
`qomiq-symbol-mask-a/-b`. Favicon je průhledný (`#121212`, v tmavém režimu
prohlížeče `#f4f4f2`), tah 88 / maska 136 jako dlaždice kvůli 16 px.

- `Logo::symbol()` dává každému vložení na stránce vlastní id masek
  (`qomiq-symbol`, `qomiq-symbol-2`…): Filament kreslí logo v sidebaru
  i v horní liště a shodná id by řez svázala se skrytou kopií.
- Symbol v hlavičce má výšku 2rem (QQ leží ve čtverci úhlopříčně, menší
  vedle tučného názvu klienta působí slabě).
- Projekty, které čtou soubory přímo (`Logo::path('qomiq-symbol.svg')`,
  faktury v QOMIQ/eshop), dostanou nové logo po `composer update`.

## Co ještě zůstává ve starém vzhledu

Filament téma (`tokens.css`, `resources/css/filament.css`) je pořád monochrom
„inkoust na papíře“, jen logo je nové.
