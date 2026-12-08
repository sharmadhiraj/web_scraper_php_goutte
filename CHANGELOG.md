# Changelog

## Unreleased

- Replaced the archived `fabpot/goutte` with Symfony BrowserKit, HttpClient, DomCrawler and CssSelector directly.
  Migration: `composer install` again; the scraping code already used `HttpBrowser`, so only the dependency changed.
- Requires PHP 8.2 or newer.
- Moved scraping into `src/ProductScraper.php` and `src/Product.php`; `index.php` is now a thin JSON endpoint.
- Added `bin/scrape` CLI with JSON and CSV output.
- Prices are now floats and handle thousands separators and decimals.
- Added request timeout, User-Agent, HTTP error handling and skipping of malformed product cards.
- Added PHPUnit tests on an HTML fixture and a GitHub Actions workflow.
- Added LICENSE, `llms.txt` and `CLAUDE.md`.
