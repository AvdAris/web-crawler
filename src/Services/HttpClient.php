<?php

namespace App\Services;

use App\Exceptions\HttpRequestException;

class HttpClient
{
    public function __construct(
        private int $maxRetries = 1
    ) {
    }

    public function get(string $url): string
    {
        for ($attempt = 0; $attempt <= $this->maxRetries; $attempt++) {
            $response = $this->executeRequest($url);

            if ($response !== null) {
                return $response;
            }
        }

        throw new HttpRequestException(
            "Failed to fetch URL after {$this->maxRetries} retry attempt(s): {$url}"
        );
    }

    private function executeRequest(string $url): ?string
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_USERAGENT => 'Mozilla/5.0 Product Scraper',
        ]);

        $response = curl_exec($curl);

        $httpStatusCode = curl_getinfo(
            $curl,
            CURLINFO_HTTP_CODE
        );

        $hasCurlError = curl_errno($curl);

        curl_close($curl);

        if (
            $hasCurlError ||
            $response === false ||
            $httpStatusCode >= 400
        ) {
            return null;
        }

        return $response;
    }
}