# PHP Web Scraper (Symfony BrowserKit)

[![CI](https://github.com/sharmadhiraj/web_scraper_php_goutte/actions/workflows/ci.yml/badge.svg)](https://github.com/sharmadhiraj/web_scraper_php_goutte/actions/workflows/ci.yml)

A small PHP 8 web scraping example. It scrapes product data from [Automation Exercise](https://www.automationexercise.com/)
using Symfony BrowserKit and DomCrawler, the components behind [Goutte](https://github.com/FriendsOfPHP/Goutte), which
is now archived.

### Example

<table>
  <tr>
    <td><b>Source Page</b></td>
    <td><b>Scraped Output</b></td>
  </tr>
  <tr>
    <td><img src="screenshots/webpage.png" width="100%" alt="Webpage"></td>
    <td><img src="screenshots/api.png" width="100%" alt="API Response"></td>
  </tr>
</table>

### Setup

Requires PHP 8.2 or newer and Composer.

```bash
git clone https://github.com/sharmadhiraj/web_scraper_php_goutte.git
cd web_scraper_php_goutte
composer install
```

### Usage

```bash
php bin/scrape        # JSON
php bin/scrape csv    # CSV
php -S localhost:8000 # then open http://localhost:8000/index.php
```

Each product has `id`, `name`, `image`, `price` and `link`.

### Tests

```bash
composer test
```

Parsing is tested offline against a saved HTML fixture.

### Migrating from Goutte

`fabpot/goutte` is archived. `Goutte\Client` is a thin wrapper over
`Symfony\Component\BrowserKit\HttpBrowser`, so replace it with `HttpBrowser` and require `symfony/browser-kit`,
`symfony/http-client`, `symfony/dom-crawler` and `symfony/css-selector`.

<hr/>

This is a simple example of data scraping. I enjoy exploring web scraping and often experiment with different stacks,
including PHP.  
Feel free to connect if you have any questions, need help, or want to discuss anything related to scraping.
