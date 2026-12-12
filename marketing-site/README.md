# principlepitch.com — marketing site

PHP 8 + MySQL site with a small admin for editing every homepage section. No build step, no Composer, no Node.
This folder is the whole site. The app at app.principlepitch.com is a separate project (`src/` in the repo root) and is deployed separately.

## What's in the release zip

Everything in this folder except `tests/`, `tools/`, `dev-router.php` and git files (see `.gitattributes`).
Build it from the repo root with:

```bash
bash marketing-site/tools/build-release.sh
```

It writes `Claude outputs/principlepitch-com-YYYY-MM-DD.zip` and refuses to run if `marketing-site/` has uncommitted changes.

## First install on Hostinger

1. hPanel → Databases → MySQL: create a database and a user with full rights on it. Note the host, name, user and password.
2. hPanel → File Manager → `public_html`: **delete the old static site first** (the old `index.html` and its asset files), so the
   old page and its outdated claims aren't left reachable. Then upload the zip and extract it there (so `index.php` sits directly in `public_html`).
3. **Straight away**, visit `https://principlepitch.com/install.php`, enter the database details and create your admin account.
   Until you do, anyone who finds the installer could run it, so don't leave a gap between extracting and installing.
   The installer writes `app/config.php` and locks itself; it can't be run again.
4. Log in at `https://principlepitch.com/admin/`.
5. Account → turn on two-factor authentication.
6. Analytics (optional): there's no Settings screen in the admin yet. In hPanel → phpMyAdmin, add rows to the `settings` table
   with `k` = `ga4_id` and/or `clarity_id`. The value `v` must include double quotes, for example `"G-ABC123XYZ"`
   (values are stored as JSON). Or run in the SQL tab: `REPLACE INTO settings (k,v) VALUES ('ga4_id','"G-ABC123XYZ"');`
   Nothing loads until a visitor clicks Accept on the cookie banner.

## Editing content

Admin → Sections. Each homepage section has its own form, a Show/Hide switch, and revisions you can restore.
Lists (pain points, picker situations, plans, FAQ, chat lines) are rows you can add, remove and reorder.

Things to know:

- **Picker:** one line per framework, written `Name | why it fits`. A framework listed under two situations shows once, tagged with both.
- **Hero rotating word:** up to 6 words. The first one is what search engines and screen readers see.
- **Pricing:** fill in "Annual price" on any plan to show a Monthly/Annual switch. Leave all of them empty to hide it.
  Plan prices also feed Google's structured data, so keep them as plain amounts like `$19`.
- **Social proof:** hidden until you add real quotes and switch the section on. Never add invented ones.

## Updating the site later

1. Build a new zip (above).
2. Upload and extract it over `public_html`, overwriting files.
3. **Never delete** `app/config.php`, `app/storage/` or `uploads/`. The zip has no `config.php` and only empty placeholder files in the other two, so extracting over the site keeps your data; just don't delete `public_html` first.

The zip also contains `.htaccess` and `install.php`. Overwriting `.htaccess` is expected (it's part of the code; don't hand-edit it on the server).
`install.php` comes back with every update but stays locked after the first install; you can delete it again afterwards.

Content you edited in the admin lives in the database and is not touched by code updates.

## Going live

The page describes Principle Pitch v2 (72+ frameworks, AI coach in every framework, Free/Pro/Team plans).
Publish it when v2 is live in the app, so every claim on the page is true on the day people read it.

## Cloudflare (optional)

If the domain goes through Cloudflare, set SSL/TLS to **Full (strict)**. The site already understands Cloudflare's HTTPS headers.

## Social image

`assets/img/og.png` (1200×630) is a screenshot of `tools/og.html`. To change it, edit that file and re-render:

```bash
"/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" --headless=new --hide-scrollbars --force-device-scale-factor=1 --window-size=1200,630 --virtual-time-budget=2000 --screenshot="$PWD/marketing-site/assets/img/og.png" "file://$PWD/marketing-site/tools/og.html"
```

## Local development

```bash
php -S 127.0.0.1:8099 -t marketing-site marketing-site/dev-router.php
```

Tests (no database needed):

```bash
php marketing-site/tests/run.php
```
