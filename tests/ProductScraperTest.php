<?php

declare(strict_types=1);

namespace Scraper\Tests;

use PHPUnit\Framework\TestCase;
use Scraper\ProductScraper;
use Symfony\Component\DomCrawler\Crawler;

final class ProductScraperTest extends TestCase
{
    private function products(): array
    {
        $html = file_get_contents(__DIR__ . "/fixtures/products.html");

        return (new ProductScraper("https://example.test"))->parse(new Crawler($html));
    }

    public function testSkipsBrokenCards(): void
    {
        $this->assertCount(2, $this->products());
    }

    public function testParsesFields(): void
    {
        $product = $this->products()[0];

        $this->assertSame(1, $product->id);
        $this->assertSame("Blue Top", $product->name);
        $this->assertSame("https://example.test/get_product_picture/1", $product->image);
        $this->assertSame(500.0, $product->price);
        $this->assertSame("https://example.test/product_details/1", $product->link);
    }

    public function testParsesDecimalPriceAndTrimsName(): void
    {
        $product = $this->products()[1];

        $this->assertSame(1299.5, $product->price);
        $this->assertSame("Men Tshirt", $product->name);
    }
}
