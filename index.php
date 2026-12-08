<?php

declare(strict_types=1);

use Scraper\ProductScraper;

require __DIR__ . "/vendor/autoload.php";

header("Content-Type: application/json");

try {
    $products = array_map(fn($product) => $product->toArray(), (new ProductScraper())->fetch());
    echo json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
} catch (Throwable $error) {
    http_response_code(502);
    echo json_encode(["error" => $error->getMessage()]);
}
