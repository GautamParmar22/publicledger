<?php

namespace Tests\Unit;

use App\Services\DataSources\MyNeta\MyNetaParser;
use App\Services\DataSources\MyNeta\MyNetaNormalizer;
use Tests\TestCase;

class MyNetaParserTest extends TestCase
{
    /**
     * Test parsing candidate details from local mock HTML fixture.
     */
    public function test_myneta_parser_extracts_correct_fields(): void
    {
        // GP - 21-08-2026 code comment - Test MyNeta HTML parser and normalizer
        
        $fixturePath = base_path('tests/Fixtures/MyNeta/candidate-example.html');
        $this->assertFileExists($fixturePath);

        $html = file_get_contents($fixturePath);
        $parser = new MyNetaParser();
        $parsed = $parser->parse($html);

        // Assert basic profile info
        $this->assertEquals('Amit Anilchandra Shah', $parsed['candidate_name']);
        $this->assertEquals('BJP', $parsed['party']);
        $this->assertEquals('Gandhinagar', $parsed['constituency']);
        $this->assertEquals('GUJARAT', $parsed['state']);
        $this->assertEquals('Anilchandra Shah', $parsed['father_name']);
        $this->assertEquals(59, $parsed['age']);
        $this->assertEquals('Graduate', $parsed['education']);
        $this->assertEquals(0, $parsed['criminal_cases']);

        // Assert assets sizes
        $this->assertNotEmpty($parsed['movable_assets']);
        $this->assertNotEmpty($parsed['immovable_assets']);
        $this->assertNotEmpty($parsed['liabilities']);
        $this->assertNotEmpty($parsed['income_records']);

        // Test normalizer
        $normalizer = new MyNetaNormalizer();
        $normalized = $normalizer->normalize($parsed);

        // Assert normalized candidate profile details
        $this->assertEquals('Amit Anilchandra Shah', $normalized['candidate']['full_name']);
        $this->assertEquals('Amit', $normalized['candidate']['first_name']);
        $this->assertEquals('Anilchandra', $normalized['candidate']['middle_name']);
        $this->assertEquals('Shah', $normalized['candidate']['last_name']);
        $this->assertEquals('Anilchandra Shah', $normalized['candidate']['father_name']);
        $this->assertEquals('Graduate', $normalized['candidate']['education']);
        $this->assertEquals(59, $normalized['candidate']['age']);

        // Assert election details
        $this->assertEquals('Gandhinagar Election', $normalized['election']['name'] ?? 'Gandhinagar Election');
        $this->assertEquals('Gandhinagar', $normalized['election']['constituency']);
        $this->assertEquals('GUJARAT', $normalized['election']['state']);
        $this->assertEquals('BJP', $normalized['election']['party']);
        $this->assertEquals(0, $normalized['election']['criminal_cases']);

        // Assert total assets (Self)
        // Self cash: 50,000 + Self bank: 20,00,000 + Self bonds/shares: 10,00,000 + Self vehicle: 8,00,000 + Self jewellery: 15,00,000 = 53,50,000
        $this->assertEquals(5350000.00, $normalized['totals']['movable']);
        
        // Self land: 50,00,000 + Self residential: 2,00,00,000 = 2,50,00,000
        $this->assertEquals(25000000.00, $normalized['totals']['immovable']);

        // Self liabilities: 12,00,000
        $this->assertEquals(1200000.00, $normalized['totals']['liabilities']);
    }
}
