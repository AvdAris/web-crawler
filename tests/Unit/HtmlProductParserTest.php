<?php

namespace Tests\Unit;

use App\Logging\Logger;
use App\Services\HtmlProductParser;
use PHPUnit\Framework\TestCase;

class HtmlProductParserTest extends TestCase
{
    private string $logFilePath;

    protected function setUp(): void
    {
        $this->logFilePath = sys_get_temp_dir() . '/parser-test-log.txt';

        if (file_exists($this->logFilePath)) {
            unlink($this->logFilePath);
        }
    }

    public function testParserExtractsProductData(): void
    {
        $parser = new HtmlProductParser(
            selectors: [
                'title' => 'h1',
                'price' => '.price_color',
                'availability' => '.availability',
            ],
            logger: new Logger($this->logFilePath)
        );

        $html = '
            <html>
                <body>
                    <h1>A Light in the Attic</h1>
                    <p class="price_color">£51.77</p>
                    <p class="availability">In stock</p>
                </body>
            </html>
        ';

        $product = $parser->parse($html, 'https://example.com/product');

        $this->assertSame('A Light in the Attic', $product->title);
        $this->assertSame('£51.77', $product->price);
        $this->assertSame('In stock', $product->availability);
        $this->assertSame('https://example.com/product', $product->url);
    }

    public function testParserUsesFallbackValueWhenFieldIsMissing(): void
    {
        $parser = new HtmlProductParser(
            selectors: [
                'title' => 'h1',
                'price' => '.price_color',
                'availability' => '.availability',
            ],
            logger: new Logger($this->logFilePath)
        );

        $html = '
            <html>
                <body>
                    <h1>Product Without Price</h1>
                    <p class="availability">In stock</p>
                </body>
            </html>
        ';

        $product = $parser->parse($html, 'https://example.com/product');

        $this->assertSame('Product Without Price', $product->title);
        $this->assertSame('N/A', $product->price);
        $this->assertSame('In stock', $product->availability);

        $this->assertFileExists($this->logFilePath);
        $this->assertStringContainsString(
            "Missing field 'price'",
            file_get_contents($this->logFilePath)
        );
    }

    protected function tearDown(): void
    {
        if (file_exists($this->logFilePath)) {
            unlink($this->logFilePath);
    }
}
}