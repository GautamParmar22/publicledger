<?php

namespace App\Services\DataSources\MyNeta;

use App\Services\DataSources\Contracts\SourceParserInterface;
use Illuminate\Support\Str;

class MyNetaParser implements SourceParserInterface
{
    /**
     * Parse MyNeta HTML content.
     */
    public function parse(string $html, array $context = []): array
    {
        // GP - 21-08-2026 code comment - Parse MyNeta HTML content
        
        $data = [
            'candidate_name' => '',
            'party' => '',
            'constituency' => '',
            'state' => '',
            'father_name' => '',
            'age' => null,
            'education' => '',
            'criminal_cases' => 0,
            'movable_assets' => [],
            'immovable_assets' => [],
            'liabilities' => [],
            'income_records' => [],
            'totals' => [
                'movable' => 0.0,
                'immovable' => 0.0,
                'liabilities' => 0.0
            ]
        ];

        if (empty($html)) {
            return $data;
        }

        // Parse DOM
        $dom = new \DOMDocument();
        // Disable errors for malformed HTML
        @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        $xpath = new \DOMXPath($dom);

        // 1. Extract Name from Title tag ("Candidate Name(Party): ...") or H2/H3 elements
        $titleNode = $xpath->query('//title')->item(0);
        if ($titleNode) {
            $rawTitle = trim($titleNode->nodeValue);
            if (preg_match('/^([^(:\-]+)/', $rawTitle, $m)) {
                $candidateName = trim($m[1]);
                $cleanLower = strtolower($candidateName);
                if (!str_contains($cleanLower, 'list of candidates') && !str_contains($cleanLower, 'candidate details') && !str_contains($cleanLower, 'not found') && !str_contains($cleanLower, 'myneta')) {
                    $data['candidate_name'] = $candidateName;
                }
            }
        }

        if (empty($data['candidate_name'])) {
            $nameNode = $xpath->query('//h2[contains(@class, "candidate-name")] | //h3[contains(@class, "candidate-name")]')->item(0);
            if ($nameNode) {
                $data['candidate_name'] = trim(preg_replace('/\s+/', ' ', $nameNode->nodeValue));
            }
        }

        // 2. Parse Profile Grid/Brief Details
        // MyNeta usually has text/lists with Party, Constituency, State, Age, S/o D/o W/o
        // We can search the whole document text or specific divs/tables
        $allText = $dom->textContent;

        // Extract using regex helper from raw text if table xpath fails
        if (preg_match('/Party\s*:\s*([^:\n\r\t]+)/i', $allText, $m)) {
            $data['party'] = trim($m[1]);
        }
        if (preg_match('/Constituency\s*:\s*([^:\n\r\t]+)/i', $allText, $m)) {
            $data['constituency'] = trim($m[1]);
        }
        if (preg_match('/State\s*:\s*([^:\n\r\t]+)/i', $allText, $m)) {
            $data['state'] = trim($m[1]);
        }
        if (preg_match('/(S\/o|D\/o|W\/o)\s*:\s*([^:\n\r]+)/i', $allText, $m)) {
            $data['father_name'] = trim($m[2]);
        }
        if (preg_match('/Age\s*:\s*(\d+)/i', $allText, $m)) {
            $data['age'] = (int) $m[1];
        }
        if (preg_match('/Educational\s+Qualification\s*:\s*([^:\n\r]+)/i', $allText, $m)) {
            $data['education'] = trim($m[1]);
        }

        // Criminal cases
        // Search for "Criminal Cases: Yes" or "Criminal Cases: (\d+)"
        if (preg_match('/Criminal\s+Cases\s*:\s*(Yes|No|\d+)/i', $allText, $m)) {
            $val = trim($m[1]);
            if (is_numeric($val)) {
                $data['criminal_cases'] = (int) $val;
            } elseif (strtolower($val) === 'yes') {
                // If it just says Yes, let's look for how many cases
                if (preg_match('/(\d+)\s+criminal\s+cases/i', $allText, $casesM)) {
                    $data['criminal_cases'] = (int) $casesM[1];
                } else {
                    $data['criminal_cases'] = 1;
                }
            } else {
                $data['criminal_cases'] = 0;
            }
        }

        // 3. Find and Parse Tables (Movable Assets, Immovable Assets, Liabilities, Incomes)
        $tables = $xpath->query('//table');
        foreach ($tables as $table) {
            $tableText = strtolower($table->textContent);
            
            // Check headers or content indicators
            if (str_contains($tableText, 'movable assets') || str_contains($tableText, 'cash') || str_contains($tableText, 'jewellery') || str_contains($tableText, 'bank deposits')) {
                // Parse Movable Assets Table
                $data['movable_assets'] = $this->parseAssetsTable($table, 'movable');
            } elseif (str_contains($tableText, 'immovable assets') || str_contains($tableText, 'agricultural land') || str_contains($tableText, 'residential buildings')) {
                // Parse Immovable Assets Table
                $data['immovable_assets'] = $this->parseAssetsTable($table, 'immovable');
            } elseif (str_contains($tableText, 'liabilities') || str_contains($tableText, 'loans from bank') || str_contains($tableText, 'loan') || str_contains($tableText, 'government dues') || str_contains($tableText, 'dues')) {
                // Parse Liabilities Table
                $data['liabilities'] = $this->parseLiabilitiesTable($table);
            } elseif (str_contains($tableText, 'financial year') && (str_contains($tableText, 'income') || str_contains($tableText, 'tax'))) {
                // Parse Incomes Table
                $data['income_records'] = $this->parseIncomeTable($table);
            }
        }

        // Calculate Totals for easy references
        foreach ($data['movable_assets'] as $asset) {
            if ($asset['ownership'] === 'self') {
                $data['totals']['movable'] += $asset['value'];
            }
        }
        foreach ($data['immovable_assets'] as $prop) {
            if ($prop['ownership'] === 'self') {
                $data['totals']['immovable'] += $prop['value'];
            }
        }
        foreach ($data['liabilities'] as $debt) {
            if ($debt['ownership'] === 'self') {
                $data['totals']['liabilities'] += $debt['value'];
            }
        }

        return $data;
    }

    /**
     * Parse Assets Table.
     */
    private function parseAssetsTable(\DOMElement $table, string $type): array
    {
        // GP - 21-08-2026 code comment - Parse assets from standard table rows
        $assets = [];
        $rows = $table->getElementsByTagName('tr');
        if (count($rows) <= 1) {
            return $assets;
        }

        // Identify headers
        // Format of header is typically: [S.No., Description, Self, Spouse, HUF, Dependent 1, Dependent 2...]
        $headers = [];
        $headerRow = $rows->item(0);
        $ths = $headerRow->getElementsByTagName('th');
        if (count($ths) === 0) {
            $ths = $headerRow->getElementsByTagName('td');
        }

        foreach ($ths as $th) {
            $headers[] = strtolower(trim($th->nodeValue));
        }

        // Standard column mapping
        // Default to: 0 = serial, 1 = description, 2 = self, 3 = spouse, 4 = huf, 5... = dependents
        for ($i = 1; $i < $rows->length; $i++) {
            $row = $rows->item($i);
            $tds = $row->getElementsByTagName('td');
            if (count($tds) < 2) {
                continue;
            }

            $desc = trim($tds->item(1)->nodeValue);
            
            // Skip totals rows inside the table to avoid double counting
            if (Str::startsWith(strtolower($desc), 'total') || Str::contains(strtolower($desc), 'gross total')) {
                continue;
            }

            // Loop through columns starting from self (usually index 2)
            for ($colIndex = 2; $colIndex < count($tds); $colIndex++) {
                $colHeader = $headers[$colIndex] ?? '';
                $ownerType = 'other';
                if (str_contains($colHeader, 'self')) {
                    $ownerType = 'self';
                } elseif (str_contains($colHeader, 'spouse')) {
                    $ownerType = 'spouse';
                } elseif (str_contains($colHeader, 'huf')) {
                    $ownerType = 'huf';
                } elseif (str_contains($colHeader, 'dependent')) {
                    $ownerType = 'dependent';
                }

                $valText = trim($tds->item($colIndex)->nodeValue);
                $value = $this->cleanNumber($valText);
                $cleanValText = strtolower($valText);

                if ($value > 0 || (!empty($valText) && $cleanValText !== 'nil' && $cleanValText !== 'n/a' && $cleanValText !== '-')) {
                    $assets[] = [
                        'category' => $this->mapAssetCategory($desc),
                        'description' => $desc,
                        'value' => $value,
                        'ownership' => $ownerType,
                        'holder_name' => ucfirst($ownerType),
                        'raw_text' => $valText
                    ];
                }
            }
        }

        return $assets;
    }

    /**
     * Parse Liabilities Table.
     */
    private function parseLiabilitiesTable(\DOMElement $table): array
    {
        // GP - 21-08-2026 code comment - Parse liabilities from standard table rows
        $liabilities = [];
        $rows = $table->getElementsByTagName('tr');
        if (count($rows) <= 1) {
            return $liabilities;
        }

        $headers = [];
        $headerRow = $rows->item(0);
        $ths = $headerRow->getElementsByTagName('th');
        if (count($ths) === 0) {
            $ths = $headerRow->getElementsByTagName('td');
        }

        foreach ($ths as $th) {
            $headers[] = strtolower(trim($th->nodeValue));
        }

        for ($i = 1; $i < $rows->length; $i++) {
            $row = $rows->item($i);
            $tds = $row->getElementsByTagName('td');
            if (count($tds) < 2) {
                continue;
            }

            $desc = trim($tds->item(1)->nodeValue);
            
            // Skip total rows
            if (Str::startsWith(strtolower($desc), 'total') || Str::contains(strtolower($desc), 'grand total')) {
                continue;
            }

            for ($colIndex = 2; $colIndex < count($tds); $colIndex++) {
                $colHeader = $headers[$colIndex] ?? '';
                $ownerType = 'other';
                if (str_contains($colHeader, 'self')) {
                    $ownerType = 'self';
                } elseif (str_contains($colHeader, 'spouse')) {
                    $ownerType = 'spouse';
                } elseif (str_contains($colHeader, 'huf')) {
                    $ownerType = 'huf';
                } elseif (str_contains($colHeader, 'dependent')) {
                    $ownerType = 'dependent';
                }

                $valText = trim($tds->item($colIndex)->nodeValue);
                $value = $this->cleanNumber($valText);
                $cleanValText = strtolower($valText);

                if ($value > 0 || (!empty($valText) && $cleanValText !== 'nil' && $cleanValText !== 'n/a' && $cleanValText !== '-')) {
                    $liabilities[] = [
                        'liability_type' => $this->mapLiabilityType($desc),
                        'institution' => $this->extractInstitution($desc),
                        'description' => $desc,
                        'value' => $value,
                        'ownership' => $ownerType,
                        'raw_text' => $valText
                    ];
                }
            }
        }

        return $liabilities;
    }

    /**
     * Parse Income Table.
     */
    private function parseIncomeTable(\DOMElement $table): array
    {
        // GP - 21-08-2026 code comment - Parse income records from table
        $incomes = [];
        $rows = $table->getElementsByTagName('tr');
        if (count($rows) <= 1) {
            return $incomes;
        }

        for ($i = 1; $i < $rows->length; $i++) {
            $row = $rows->item($i);
            $tds = $row->getElementsByTagName('td');
            if (count($tds) < 3) {
                continue;
            }

            $personTypeStr = strtolower(trim($tds->item(0)->nodeValue));
            $fy = trim($tds->item(1)->nodeValue);
            $amountText = trim($tds->item(2)->nodeValue);
            $amount = $this->cleanNumber($amountText);

            $ownerType = 'other';
            if (str_contains($personTypeStr, 'self') || str_contains($personTypeStr, 'candidate')) {
                $ownerType = 'self';
            } elseif (str_contains($personTypeStr, 'spouse')) {
                $ownerType = 'spouse';
            } elseif (str_contains($personTypeStr, 'dependent')) {
                $ownerType = 'dependent';
            }

            if ($amount > 0 || !empty($fy)) {
                $incomes[] = [
                    'income_type' => 'salary', // default
                    'financial_year' => $fy,
                    'amount' => $amount,
                    'ownership' => $ownerType,
                    'raw_text' => $amountText
                ];
            }
        }

        return $incomes;
    }

    /**
     * Map description to asset category.
     */
    private function mapAssetCategory(string $desc): string
    {
        // GP - 21-08-2026 code comment - Map description text to asset category
        $desc = strtolower($desc);
        if (str_contains($desc, 'cash')) {
            return 'cash';
        }
        if (str_contains($desc, 'deposit') || str_contains($desc, 'bank')) {
            return 'bank_deposit';
        }
        if (str_contains($desc, 'bond') || str_contains($desc, 'debenture') || str_contains($desc, 'share') || str_contains($desc, 'equity')) {
            return 'security';
        }
        if (str_contains($desc, 'lic') || str_contains($desc, 'insurance') || str_contains($desc, 'postal')) {
            return 'insurance';
        }
        if (str_contains($desc, 'motor') || str_contains($desc, 'vehicle') || str_contains($desc, 'car') || str_contains($desc, 'yacht') || str_contains($desc, 'aircraft')) {
            return 'vehicle';
        }
        if (str_contains($desc, 'jewellery') || str_contains($desc, 'gold') || str_contains($desc, 'silver') || str_contains($desc, 'bullion')) {
            return 'jewellery';
        }
        return 'other_movable';
    }

    /**
     * Map description to liability type.
     */
    private function mapLiabilityType(string $desc): string
    {
        // GP - 21-08-2026 code comment - Map description text to liability type
        $desc = strtolower($desc);
        if (str_contains($desc, 'bank') || str_contains($desc, 'loan')) {
            return 'bank_loan';
        }
        if (str_contains($desc, 'dues') || str_contains($desc, 'government')) {
            return 'government_dues';
        }
        return 'other_liability';
    }

    /**
     * Extract institution name from description.
     */
    private function extractInstitution(string $desc): ?string
    {
        // GP - 21-08-2026 code comment - Extract institution from description
        if (preg_match('/(Bank of India|SBI|State Bank of India|HDFC|ICICI|Punjab National Bank|PNB|LIC)/i', $desc, $matches)) {
            return $matches[1];
        }
        return null;
    }

    /**
     * Extract and parse number from Indian format (e.g. ₹ 12,34,567 / ~ 12 Lacs).
     */
    private function cleanNumber(string $text): float
    {
        // GP - 21-08-2026 code comment - Clean and extract numeric values from formatted text
        
        $text = html_entity_decode($text);
        $text = str_replace(['Rs', 'Rs.', '₹', ',', ' ', "\xc2\xa0", "\n", "\r", "\t"], '', $text);
        
        if (str_contains($text, '~')) {
            $parts = explode('~', $text);
            $text = $parts[0];
        }

        if (preg_match('/^[-+]?[0-9]*\.?[0-9]+/', $text, $matches)) {
            return (float) $matches[0];
        }

        return 0.0;
    }
}
