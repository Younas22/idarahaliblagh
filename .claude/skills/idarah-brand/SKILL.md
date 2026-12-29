---
name: idarah-brand
description: Facts, wording, brand rules and code map for the Idarah Al-Iblagh madrasa website. Use before writing content, designing a page, or changing code in this repository.
---

# Idarah Al-Iblagh (ادارہ الابلاغ)

## Facts (do not invent others)
- Madrasa in Sadiqabad, founded 2025. Address: شفقت گارڈن، صمدانی روڈ، صادق آباد / Shafqat Garden, Samdani Road, Sadiqabad.
- Phone 03035068499. Email idarahalibalaghofficialalibala@gmail.com. Site idarahaliblagh.org.
- Founder: Muhammad Arslan. Current muhtamim: Muhammad Arslan Owaisi.
- Tagline: علم، تعلیم اور خدمت / Knowledge, education and service.
- Departments: Hifz and Nazra; contemporary education up to middle; Dars-e-Nizami; short courses.
- Durations: Nazra at least 1 year; Hifz 2 to 2.5 years; Dars-e-Nizami 6 years; beliefs and practices 40 days (daily); Hadith about 40 days; Seerah 2 months; ilhad 2 months (weekly); translation of the Qur'an 5 months; tafsir 2.5 years.
- Monthly fees: Nazra Rs 500, Hifz Rs 1,000, Dars-e-Nizami Rs 2,000.
- Admissions: Dars-e-Nizami 1 Shawwal to 15 Dhu al-Qa'dah; Hifz and Nazra from the start of Shawwal and through the year as required.
- Quarterly journal: «عرفان» / Irfan. The full supplied text, Urdu and English, is in `app/seed.php`.
- Columnists (کالم نگار): the first five, with their supplied Urdu text, are in `app/columnists.php`. A blog post belongs to a columnist when its author is the same Urdu name.
- Articles the client sends in chat are added once through `app/articles.php` (text in `app/articles/`, picture in `assets/img/articles/`) with a higher `SCHEMA_VERSION`; after that they are edited in the admin panel. Keep the author's words as sent.
- گوشۂ ادب (Literary corner) is `/adab`: the blog posts whose Urdu category is «گوشۂ ادب».
- The live site's content is edited in the admin panel, so the database can be newer than the seed.

## Voice
Dignified, plain Urdu; clear English. Write "Idarah Al-Iblagh". Never attribute words, fatwas or articles to a scholar unless supplied. Every public text needs Urdu and English: `t('اردو', 'English')`.

## Brand
- Teal `#18757E`, gold-bronze `#896E3E` (the owner's own colours, 23 Dec 2026). Light and dark tokens are in `assets/src/tailwind.css` (bg, surface, tint, ink, muted, line, primary, accent). Use the tokens, not raw colours.
- Admins can upload Urdu and English logos in Settings and choose which shows in the top menu and footer (`logo_html()`). Built-in logo files in `assets/img`: `mark.svg` (arches), `calligraphy.svg` (name), `logo.svg`. They take the text colour.
- Motifs: the pointed arch (`.door`, `.frame`), the square dot (`.nuqta`), and the eight-pointed star (`.writer-photo`). The home header shows the owner's three dome pictures in gilded arches; every other page starts with `page_head()`, which shows one of the three. Never put text over the calligraphy in those pictures or rotate it. The client rejected large black "الابلاغ" lettering and the drawn mosque scene in the hero; do not bring either back.
- Section titles use `heading()` or `.plaque` (a cartouche); sub headings use `.sub`. The client asked for shaped headings, so do not leave a plain one.
- The top menu follows banuri.edu.pk: `.has-pop` drop-downs that unfold, for About, Courses (every course) and Publications (Irfan, blog, videos, columnists, newest posts).
- Type: Mehr Nastaliq Web for Urdu (the client chose it to match banuri.edu.pk, with the same sizes: 18px text, 24px card titles, 30px section titles), Alexandria for English and numbers. Urdu needs a line height near 1.7. Mehr has one weight, so `font-synthesis: none` stays on: browser-made bold looked like another font to the client. Show emphasis in Urdu with size, colour or shape. Keep `assets/fonts/CREDITS.txt`, the font licence requires it.
- Material feel: elevation, ripple, bottom navigation and bottom sheet on phones.

## Code map
- Plain PHP 8 and MySQL, no framework, no build step on the server. `assets/js/router.js` swaps pages without a reload.
- `app/modules.php` defines every content type. Add a field or type there and raise `SCHEMA_VERSION` in `app/schema.php`; tables, admin list and admin form follow.
- `app/site.php` public routes, `app/admin.php` admin routes, `views/` templates.
- `assets/css/site.css` is the website's custom CSS, `assets/css/admin.css` the admin's.
- After changing Tailwind classes run `npm run build` and commit `assets/css/tailwind.css`.
- Escape output with `e()`. Editor HTML must pass `clean_html()`. Every POST form needs `csrf_field()`. Check `can(module, action)` in admin routes.
- Never commit passwords. The server config is `idarah-config.php`, one level above `public_html`.
- A Hostinger deploy empties `public_html`. Anything written at run time goes in `data_dir()` (`idarah-data/` above it), never in the project folder.
- A new admin page, module or field also needs its text in `app/guide.php` and new pictures from `tools/guide-shots.js` (demo data only, never the live site).
