# Web Crawler

A lightweight PHP 8 web crawler that scrapes product information from configured URLs and stores the results in SQLite.

The crawler fetches HTML content using cURL, parses product information using `simple_html_dom`, and persists the scraped data into a local SQLite database.

The application is containerized with Docker and can be executed with a single command.

## Features

- Scrapes product title, price, and availability
- Uses configurable CSS selectors
- Persists product data in SQLite
- Logs warnings and errors to `log.txt`
- Continues execution when individual URLs fail
- Retries failed HTTP requests
- Updates existing products instead of creating duplicates
- Includes focused unit tests with PHPUnit

## Requirements

The project runs entirely through Docker.

Required software:

- Docker
- Docker Compose

No local PHP, Composer, or SQLite installation is required.

## Running the Scraper

Run the scraper with:

```bash
docker compose up
```

The crawler will:

1. Fetch configured product URLs
2. Parse product information
3. Store results in `storage/products.sqlite`
4. Log warnings and errors to `storage/log.txt`

Example output:

```text
Scraping: https://books.toscrape.com/catalogue/a-light-in-the-attic_1000/index.html
Saved: A Light in the Attic

Scraping: https://books.toscrape.com/catalogue/tipping-the-velvet_999/index.html
Saved: Tipping the Velvet
```

## Running Tests

Run the test suite with:

```bash
docker compose run --rm scraper composer test
```

The project includes focused unit tests for:

- HTML parsing behavior
- Missing field fallback handling and logging
- SQLite product insertion
- Product updates for existing URLs

Example output:

```text
Html Product Parser (Tests\Unit\HtmlProductParser)
 ✔ Parser extracts product data
 ✔ Parser uses fallback value when field is missing
```

## Configuration

Scraper configuration is stored in the `config/` directory.

### URLs

Target URLs are configured in:

```text
config/urls.php
```

Example:

```php
return [
    'https://books.toscrape.com/catalogue/a-light-in-the-attic_1000/index.html',
    'https://books.toscrape.com/catalogue/tipping-the-velvet_999/index.html',
];
```

### CSS Selectors

Product fields are configured through CSS selectors in:

```text
config/selectors.php
```

Example:

```php
return [
    'title' => 'h1',
    'price' => '.price_color',
    'availability' => '.availability',
];
```

This makes the scraper easier to adapt to different page structures without changing application logic.

## Project Structure

```text
src/            Application code
config/         URLs and CSS selectors
storage/        SQLite database and logs
tests/          PHPUnit tests
```

## Database Behavior

Scraped products are stored in:

```text
storage/products.sqlite
```

Products are uniquely identified by URL.

If the scraper is executed multiple times:

- Existing products are updated
- New products are inserted
- Duplicate rows are not created

This allows the database to represent the latest known state of each product.

### Timestamp Format

`scraped_at` is stored in **UTC** using **ISO 8601** format.

Example:

```text
2026-05-28T13:42:18+00:00
```

## Logging

Warnings and errors are written to:

```text
storage/log.txt
```

The scraper continues processing remaining URLs if an individual request fails.

Examples of logged events include:

- Failed HTTP requests
- Invalid URLs
- Missing product fields

When a product field cannot be extracted, the scraper:

1. Logs a warning
2. Stores `N/A` as a fallback value
3. Continues execution

## Technical Notes

### HTML Parser Dependency

The assessment explicitly requested the use of `simple_html_dom`.

The Composer package used is:

```text
simplehtmldom/simplehtmldom:2.0-RC2
```

This version is pinned through `composer.lock` to ensure reproducible installs.

### PHP 8 Deprecation Warnings

The selected `simple_html_dom` package emits PHP 8 deprecation warnings internally.

These warnings originate from the third-party dependency rather than application code and are suppressed during runtime and PHPUnit execution to keep scraper output and test results clean.

## Included Deliverables

As requested in the assessment description, the repository includes:

```text
storage/products.sqlite
storage/log.txt
```

These files are committed as sample scraper artifacts.

- `products.sqlite` contains a successful scraper run with valid product data
- `log.txt` includes example warning/error entries demonstrating invalid URL handling and missing field fallback behavior

These files are included solely because they are explicitly listed in the assessment deliverables and would normally be generated at runtime.

## Future Improvements

- Content hashing to avoid unnecessary updates
- Support for additional fetch strategies (e.g. Puppeteer)
- Site-specific parsers for multiple website structures
- Historical product tracking