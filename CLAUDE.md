# web_scraper_php_goutte

PHP 8.2+ scraping example. Fetching and parsing are separate in `src/ProductScraper.php` so parsing is tested offline
against `tests/fixtures/products.html`.

- Install: `composer install`
- Test: `composer test`
- Run: `php bin/scrape [json|csv]` or serve `index.php`
- Use double-quoted strings and keep `index.php` and `bin/scrape` thin.
