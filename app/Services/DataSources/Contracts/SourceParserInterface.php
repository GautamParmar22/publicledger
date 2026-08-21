<?php

namespace App\Services\DataSources\Contracts;

interface SourceParserInterface
{
    /**
     * Parse raw document content into a structured key-value array.
     *
     * @param string $content
     * @param array $context
     * @return array
     */
    public function parse(string $content, array $context = []): array;
}
