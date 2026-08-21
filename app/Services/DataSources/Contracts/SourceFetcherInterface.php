<?php

namespace App\Services\DataSources\Contracts;

interface SourceFetcherInterface
{
    /**
     * Fetch raw document content safely from URL.
     *
     * @param string $url
     * @return array [success => bool, content => string, status => int, error => string]
     */
    public function fetch(string $url): array;
}
