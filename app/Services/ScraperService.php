<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class ScraperService
{
    public function scrapeClientContext(string $url): string
    {
        try {
            $client = new Client(['timeout' => 5.0]);
            $response = $client->get($url);
            $html = (string) $response->getBody();

            $title = '';
            $description = '';

            if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $matches)) {
                $title = trim($matches[1]);
            }

            if (preg_match('/<meta[^>]*name=["\']description["\'][^>]*content=["\'](.*?)["\']/is', $html, $matches)) {
                $description = trim($matches[1]);
            }

            return "Client Title: {$title}. Description: {$description}";

        } catch (\Exception $e) {
            Log::error("Failed to scrape {$url}: " . $e->getMessage());
            return "Context unavailable.";
        }
    }
}
