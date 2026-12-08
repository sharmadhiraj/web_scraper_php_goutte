<?php

declare(strict_types=1);

namespace Scraper;

use RuntimeException;
use Symfony\Component\BrowserKit\HttpBrowser;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpClient\HttpClient;

final class ProductScraper
{
    public const BASE_URL = "https://www.automationexercise.com";

    public function __construct(private readonly string $baseUrl = self::BASE_URL)
    {
    }

    /** @return Product[] */
    public function fetch(): array
    {
        $client = new HttpBrowser(HttpClient::create([
            "timeout" => 15,
            "headers" => ["User-Agent" => "Mozilla/5.0 (compatible; web-scraper-php-example)"],
        ]));
        $crawler = $client->request("GET", $this->baseUrl);

        $status = $client->getResponse()->getStatusCode();
        if ($status >= 400) {
            throw new RuntimeException("Request to {$this->baseUrl} failed with HTTP $status");
        }

        return $this->parse($crawler);
    }

    /** @return Product[] */
    public function parse(Crawler $crawler): array
    {
        $cards = $crawler->filter("div.features_items>div.col-sm-4");
        $products = [];

        foreach ($cards as $card) {
            $product = $this->parseCard(new Crawler($card));
            if ($product !== null) {
                $products[] = $product;
            }
        }

        return $products;
    }

    private function parseCard(Crawler $card): ?Product
    {
        $info = $card->filter("div.productinfo");
        $link = $card->filter("li > a");
        if ($info->count() === 0 || $link->count() === 0) {
            return null;
        }

        return new Product(
            id: (int)$info->filter("a")->attr("data-product-id"),
            name: trim($info->filter("p")->text()),
            image: $this->baseUrl . $info->filter("img")->attr("src"),
            price: $this->parsePrice($info->filter("h2")->text()),
            link: $this->baseUrl . $link->attr("href"),
        );
    }

    private function parsePrice(string $text): float
    {
        preg_match("/\d[\d,]*(?:\.\d+)?/", $text, $match);

        return (float)str_replace(",", "", $match[0] ?? "0");
    }
}
