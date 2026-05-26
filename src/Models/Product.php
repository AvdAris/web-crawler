<?php

namespace App\Models;

readonly class Product
{
    public function __construct(
        public string $title,
        public string $price,
        public string $availability,
        public string $url
    ) {
    }
}