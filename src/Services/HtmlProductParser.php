<?php

namespace App\Services;

use App\Logging\Logger;
use App\Models\Product;
use RuntimeException;
use simple_html_dom;

class HtmlProductParser
{
    public function __construct(
        private array $selectors,
        private Logger $logger
    ) {
    }

    public function parse(string $htmlContent, string $url): Product
    {
        $html = str_get_html($htmlContent);

        if ($html === false) {
            throw new RuntimeException("Could not parse HTML for URL: {$url}");
        }

        $title = $this->extractText($html, 'title', $url);
        $price = $this->extractText($html, 'price', $url);
        $availability = $this->extractText($html, 'availability', $url);

        $html->clear();

        return new Product(
            title: $title,
            price: $price,
            availability: $availability,
            url: $url
        );
    }

    private function extractText(
        simple_html_dom $html,
        string $field,
        string $url
    ): string {
        $selector = $this->selectors[$field] ?? null;

        if ($selector === null) {
            $this->logger->warning("Missing selector for field '{$field}'.");

            return 'N/A';
        }

        $element = $html->find($selector, 0);

        if ($element === null) {
            $this->logger->warning("Missing field '{$field}' for URL: {$url}");

            return 'N/A';
        }

        $value = trim($element->plaintext);

        if ($value === '') {
            $this->logger->warning("Empty field '{$field}' for URL: {$url}");

            return 'N/A';
        }

        return $value;
    }
}