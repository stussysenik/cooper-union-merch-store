# Cooper Union Merch Store

A Laravel storefront with server-rendered Blade pages and UnoCSS utilities.

**Reviewed 2026-11-27** · 2026-05-30 → 2026-05-30 · 1 commit

- **What it is** — Product browsing, search, categories, detail pages, and a session cart.
- **Focus** — Sell campus merch without a client-side framework.
- **Learning outcome** — Build a full browse-to-cart flow in Blade with CSS generated at build time.
- **Innovation** — UnoCSS classes are safelisted in `uno.config.ts` and emitted through Vite, so Blade templates get utility styling without a JS runtime.
- **Build** — one-day build, 1 commit

## Screenshots / evidence

No captured visual surface — no browser capture of the storefront was saved.

## Run

```bash
composer require laravel/boost --dev
php artisan boost:install
composer run dev
composer test
```

## Details

- Routes live in `routes/web.php`; controllers are `ProductController` and `CartController`.
- Cart actions are `/cart/add`, `/cart/update`, and `/cart/remove`.
