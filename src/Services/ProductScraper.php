<?php

namespace App\Services;

use App\Exceptions\HttpRequestException;
use App\Logging\Logger;
use App\Repositories\ProductRepository;
use Throwable;

class ProductScraper
{
    public function __construct(
        private HttpClient $httpClient,
        private HtmlProductParser $parser,
        private ProductRepository $productRepository,
        private Logger $logger
    ) {
    }

    public function run(array $urls): void
    {
        foreach ($urls as $url) {
            echo "Scraping: {$url}" . PHP_EOL;

            try {
                $html = $this->httpClient->get($url);

                $product = $this->parser->parse($html, $url);

                $this->productRepository->save($product);

                echo "Saved: {$product->title}" . PHP_EOL . PHP_EOL;
            } catch (HttpRequestException $exception) {
                $this->logger->error($exception->getMessage());

                echo "Failed request: {$url}" . PHP_EOL . PHP_EOL;
            } catch (Throwable $exception) {
                $this->logger->error(
                    "Failed to process URL {$url}: {$exception->getMessage()}"
                );

                echo "Failed to process: {$url}" . PHP_EOL . PHP_EOL;
            }
        }
    }
}