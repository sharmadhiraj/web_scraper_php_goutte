<?php

declare(strict_types=1);

namespace Scraper;

final class Product
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $image,
        public readonly float $price,
        public readonly string $link,
    ) {
    }

    public function toArray(): array
    {
        return get_object_vars($this);
    }
}
