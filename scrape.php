<?php

error_reporting(E_ALL & ~E_DEPRECATED);

require __DIR__ . '/vendor/autoload.php';

use App\Logging\Logger;
use App\Repositories\ProductRepository;
use App\Services\HtmlProductParser;
use App\Services\HttpClient;
use App\Services\ProductScraper;

$urls = require __DIR__ . '/config/urls.php';
$selectors = require __DIR__ . '/config/selectors.php';

$logger = new Logger(
    __DIR__ . '/storage/log.txt'
);

$httpClient = new HttpClient(
    maxRetries: 1
);

$parser = new HtmlProductParser(
    selectors: $selectors,
    logger: $logger
);

$pdo = new PDO('sqlite:' . __DIR__ . '/storage/products.sqlite');
$productRepository = new ProductRepository($pdo);

$scraper = new ProductScraper(
    httpClient: $httpClient,
    parser: $parser,
    productRepository: $productRepository,
    logger: $logger
);

$scraper->run($urls);