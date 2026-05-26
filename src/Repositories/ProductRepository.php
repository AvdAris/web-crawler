<?php

namespace App\Repositories;

use App\Models\Product;
use PDO;

class ProductRepository
{
    private PDO $connection;

    public function __construct(string $databasePath)
    {
        $this->connection = new PDO("sqlite:{$databasePath}");

        $this->connection->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $this->initializeDatabase();
    }

    public function save(Product $product): void
    {
        $statement = $this->connection->prepare(
            '
            INSERT INTO products (
                url,
                title,
                price,
                availability,
                scraped_at
            ) VALUES (
                :url,
                :title,
                :price,
                :availability,
                :scraped_at
            )
            '
        );

        $statement->execute([
            'url' => $product->url,
            'title' => $product->title,
            'price' => $product->price,
            'availability' => $product->availability,
            'scraped_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function initializeDatabase(): void
    {
        $this->connection->exec(
            '
            CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                url TEXT NOT NULL,
                title TEXT NOT NULL,
                price TEXT NOT NULL,
                availability TEXT NOT NULL,
                scraped_at TEXT NOT NULL
            )
            '
        );
    }
}