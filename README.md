# Custom WordPress Theme (Roots Sage 11 + Vite + Bootstrap 5)

A custom WordPress starter theme built on **Roots Sage 11** — bringing **Laravel Blade templating**, **Vite 6 asset bundling**, **Bootstrap 5**, and **Sass** into modern WordPress engineering.

---

## What is Sage? (For Non-Technical & Non-WP Reviewers)

If you haven't worked with **Roots Sage** before: standard WordPress themes mix HTML, database queries, and PHP logic together in the same files, which gets hard to maintain as a site grows.

**Sage** is an open-source starter theme that applies **Laravel's modern MVC-style architecture** to WordPress:
- **Cleaner Templates (Blade):** Separates presentation markup from backend PHP logic.
- **Modern Frontend Build (Vite 6):** Compiles Sass and JavaScript into fast, optimized production bundles instead of loading bulky unoptimized scripts.
- **Built-In Localization (i18n):** Automated translation scripts (`wp i18n`) for multilingual websites.

---

## Technical Stack & Customizations

- **Theme Framework:** Roots Sage 11 (Acorn / Laravel Blade templates)
- **Build Tooling:** Vite 6 (`vite`, `@roots/vite-plugin`, `laravel-vite-plugin`), Node `>=20`
- **Frontend UI:** Bootstrap 5.3, Sass, `@floating-ui/dom`, `animate.css`, `instant.page` (prefetching for faster perceived navigation)
- **i18n Workflow:** Preconfigured npm scripts for `.pot`, `.po`, `.mo`, and JSON translation generation

---

## Local Setup

```bash
# Install PHP & Node dependencies (Node >= 20 required)
composer install
npm install

# Start Vite dev server
npm run dev

# Build production assets
npm run build
```
