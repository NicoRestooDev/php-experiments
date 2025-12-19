# PHP Experiments 🐘

**Short description:** A tiny playground for learning PHP basics and testing Composer packages.

## What's included ✅

- A simple entry script: `index.php` (moved from `test.php`) demonstrating variables, functions, and conditionals.
- Composer autoloading (see `vendor/autoload.php`) and the `cocur/slugify` dependency used in `index.php`.
- Minimal examples for CLI output (newlines), string interpolation, and function composition.

## Quick start 🔧

1. Install dependencies (requires Composer):

```bash
composer install
```

2. Run the script in your terminal:

```bash
php index.php
```

You should see simple numeric and string output plus slugified text.

## Notes 💡

- The project is intentionally minimal — it’s for learning and experimentation.
- Use `PHP_EOL` or `"\n"` for CLI newlines; use `<br>` or `nl2br()` when printing to a browser.

---

Made for quick experiments and learning. Feel free to add tests, more examples, or a proper project structure as you learn more.