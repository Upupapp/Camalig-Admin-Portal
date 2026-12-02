# Camalig Admin Portal

The Administrative Portal of the LGU digital platform for the **Municipality of
Camalig, Albay** (Region V — Bicol, 50 barangays). LGU personnel use it to:

- process document requests (Dokyu) and assistance requests (Tulong)
- manage constituents, households and resident profiling
- publish announcements, banners and events (Balita)
- run Sakuna, the disaster-management module (incidents, evacuation centres,
  relief, damage assessment, BDRRMC forms)
- manage personnel, roles and permissions, reports and settings

There is no citizen portal in this repository.

There is no backend yet: in demo mode (the default) the portal runs on sample
data in the browser. When an API exists, the same code talks to it over HTTP.

## Run it locally

Requirements: PHP 8.3, Composer, Node 20.

```bash
composer install
cp .env.example .env
php artisan key:generate
npm ci
npm run build          # required: without the Vite manifest every route 500s
php artisan serve --port=8001
```

Open http://127.0.0.1:8001 — it lands on the LGU personnel sign-in.

### Demo mode (default, no backend needed)

`VITE_DEMO_MODE=true` in `.env` runs the whole portal on sample data inside the
browser: `resources/js/api/demo/` answers every API call the pages make.

- Sign in with any password. The Employee ID picks the role: `SA-001` Super
  Admin, `MA-001` Municipal Admin, `DH-001` Department Head, `DS-001` Staff
  (all personnel are in `config/camalig_rbac.php`).
- Changes you make (approvals, new records) are kept in this browser's
  localStorage. To start over, run `camaligDemoReset()` in the browser console
  and reload.
- The demo reads config fixtures from `resources/js/api/demo/fixtures.json`;
  after editing `config/camalig*.php`, run `php scripts/demo-fixtures.php`.

### With a real backend

Set `VITE_DEMO_MODE=false` and `VITE_API_BASE_URL` to the API (for a local
Laravel API, `http://localhost:8000/api/v1`), then `npm run build` again,
because Vite bakes both into the bundle.

## Building the deployable site

```bash
npm run build && php export.php    # writes dist/ (static HTML, no PHP at runtime)
```

In production there is no PHP: `export.php` renders every route to flat HTML
in `dist/`, so every API call is a browser call to Camalig-Backend.

## Tests

```bash
php artisan test
bash scripts/gate.sh   # full check (build, tests, static export) before an important push
```

There is no pre-push hook: the gate is run by hand.

## Branding

The Camalig design (December 2026): white cards on a soft grey-green page, a
white sidebar, one green for actions and the active state, and amber for what
waits on someone. No seal on cards and no multicolour stripes: a hairline
(`--color-line`) separates what needs separating.

- Type: Plus Jakarta Sans for the interface, Lora for the few display titles
  (Verify, not found). Page titles have no line under them.
- Colours (`resources/css/app.css` `@theme`):
  Camalig green `#2f6a4f` (`brand-600`), deep green `#0c3b2e` (ink and
  `navy-900`), sage `#6d9773`, pale green `#e3efe6` (`brand-100`), amber
  `#ffba00` (`gold-400`), earth `#b46617`, page `#f3f5f3` (`canvas`),
  line `#edf0ed`.
- Radii: 14px for cards, 12px for inner tiles, 9–10px for controls.
- The whole interface runs at 90% (`--ui-zoom`, owner 2026-12-02).
- Seal: `public/images/camalig/camalig-seal.png` (128 and 64 px sizes beside
  it, and `public/favicon.ico`); it appears on the sign-in, the sidebar and
  printed papers only.
- Photos in `public/images/camalig/`: Mayon over Sumlang Lake, the old stone
  church, bamboo rafts on the lake, and a road with Mayon behind it (the
  sign-in carousel, the loading screen and the dashboard banners).
  Resident photos, ID images and barangay seals are placeholders.

## Facts used in the sample data

Camalig, Albay (PSGC 0500502000, ZIP 4502), Region V, 50 barangays (7 in the
poblacion), 130.90 km², 72,042 people (PSA 2020). Mayor Carlos Irwin G.
Baldo, Jr., Vice Mayor Maria Ahrdail G. Baldo (2025–2028). Patron St. John the
Baptist (24 June), Pinangat Festival. Parts of Anoling, Quirangay, Sua and
Tumpa lie inside Mayon's 6-km permanent danger zone. All of it is in
`config/camalig.php`, with the sources noted there; barangay populations other
than Ilawod and Tumpa are placeholders and say so.

## Stack

Laravel 12 (routes and views only) · Blade · TailwindCSS 4 · Alpine.js ·
Chart.js · Lucide · Vite.
