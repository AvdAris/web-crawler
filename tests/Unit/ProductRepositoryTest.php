<?php

namespace Tests\Unit;

use App\Models\Product;
use App\Repositories\ProductRepository;
use PDO;
use PHPUnit\Framework\TestCase;

class ProductRepositoryTest extends TestCase
{
    private PDO $connection;
    private ProductRepository $repository;

    protected function setUp(): void
    {
        $this->connection = new PDO('sqlite::memory:');

        $this->repository = new ProductRepository(
            $this->connection
        );
    }

    public function testRepositoryInsertsProduct(): void
    {
        $product = new Product(
            url: 'https://example.com/product',
            title: 'Test Product',
            price: '£10.00',
            availability: 'In stock'
        );

        $this->repository->save($product);

        $statement = $this->connection->query(
            'SELECT * FROM products'
        );

        $savedProducts = $statement->fetchAll(
            PDO::FETCH_ASSOC
        );

        $this->assertCount(1, $savedProducts);

        $savedProduct = $savedProducts[0];

        $this->assertSame(
            'https://example.com/product',
            $savedProduct['url']
        );

        $this->assertSame(
            'Test Product',
            $savedProduct['title']
        );

        $this->assertSame(
            '£10.00',
            $savedProduct['price']
        );

        $this->assertSame(
            'In stock',
            $savedProduct['availability']
        );

        $this->assertNotEmpty(
            $savedProduct['scraped_at']
        );
    }

    public function testRepositoryUpdatesExistingProduct(): void
    {
        $product = new Product(
            url: 'https://example.com/product',
            title: 'Original Product',
            price: '£10.00',
            availability: 'In stock'
        );

        $this->repository->save($product);

        $updatedProduct = new Product(
            url: 'https://example.com/product',
            title: 'Updated Product',
            price: '£20.00',
            availability: 'Out of stock'
        );

        $this->repository->save($updatedProduct);

        $statement = $this->connection->query(
            'SELECT * FROM products'
        );

        $savedProducts = $statement->fetchAll(
            PDO::FETCH_ASSOC
        );

        $this->assertCount(1, $savedProducts);

        $savedProduct = $savedProducts[0];

        $this->assertSame(
            'Updated Product',
            $savedProduct['title']
        );

        $this->assertSame(
            '£20.00',
            $savedProduct['price']
        );

        $this->assertSame(
            'Out of stock',
            $savedProduct['availability']
        );
    }
}