<?php

namespace App\Services\DataSources\Contracts;

interface SourceNormalizerInterface
{
    /**
     * Normalize parsed values into a standard structure for the platform models.
     *
     * @param array $parsedData
     * @return array
     */
    public function normalize(array $parsedData): array;
}
