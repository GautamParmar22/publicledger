<?php

namespace App\Services\DataSources\MyNeta;

use App\Services\DataSources\Contracts\SourceFetcherInterface;
use App\Services\Scraping\ScrapingService;

class MyNetaFetcher implements SourceFetcherInterface
{
    protected ScrapingService $scrapingService;

    public function __construct(ScrapingService $scrapingService)
    {
        // GP - 21-08-2026 code comment - Construct MyNeta fetcher
        $this->scrapingService = $scrapingService;
    }

    public function fetch(string $url): array
    {
        // GP - 21-08-2026 code comment - Fetch candidate URL using safe ScrapingService
        return $this->scrapingService->fetchPricingPage($url);
    }
}
