# Idarah Al-Iblagh website

Public website (Urdu and English) and admin panel for idarahaliblagh.org. PHP 8.1+, MySQL, Tailwind CSS.

## First setup on the server
1. Deploy this repository to `public_html`.
2. Open the site. The setup form asks for the database password and creates the first admin.
3. The config is saved as `idarah-config.php` above `public_html`, so later deploys do not touch it.

Every push to `main` deploys to idarahaliblagh.org through Hostinger's GitHub connection.

The admin panel is at `/admin`. Uploaded files are stored in `idarah-data/`, also above `public_html`, because each deploy empties `public_html`. `index.php` serves them at `/uploads/...`.

## Local development
```
npm install
npm run watch
php -S localhost:8000 dev-router.php
```
Run `npm run build` before committing changes to templates.

## Admin guide

`/admin/guide` explains every admin page in Urdu and English. The wording is in `app/guide.php` and the pictures are in `assets/img/guide/`. After changing an admin screen, run the site locally with demo data and retake the pictures: `BASE=http://localhost:8000 EMAIL=... PASS=... node tools/guide-shots.js` (needs Playwright).
