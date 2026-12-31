<?php

declare(strict_types=1);

use Atalaia\Services\ProfessionalService;
use PHPUnit\Framework\TestCase;

final class ProfessionalReadinessTest extends TestCase
{
    public function testIncompleteProfileListsMissingFields(): void
    {
        $result = ProfessionalService::evaluateRecommendationReadiness(
            ['area' => null, 'experience_level' => null, 'accepts_remote' => false, 'accepts_hybrid' => false, 'accepts_onsite' => false],
            [],
            [],
            []
        );

        $this->assertFalse($result['ready']);
        $this->assertCount(4, $result['missing']);
    }

    public function testHybridOrOnsiteRequiresWorkLocations(): void
    {
        $result = ProfessionalService::evaluateRecommendationReadiness(
            ['area' => 'Dados', 'experience_level' => 'junior', 'accepts_remote' => false, 'accepts_hybrid' => true, 'accepts_onsite' => false],
            [],
            [['skill_id' => 1]],
            []
        );

        $this->assertFalse($result['ready']);
        $this->assertContains('Localidades de trabalho aceitas (município e UF)', $result['missing']);
    }

    public function testRemoteOnlyDoesNotRequireWorkLocations(): void
    {
        $result = ProfessionalService::evaluateRecommendationReadiness(
            ['area' => 'Backend', 'experience_level' => 'pleno', 'accepts_remote' => true, 'accepts_hybrid' => false, 'accepts_onsite' => false],
            [],
            [['skill_id' => 2]],
            []
        );

        $this->assertTrue($result['ready']);
        $this->assertSame([], $result['missing']);
    }
}
