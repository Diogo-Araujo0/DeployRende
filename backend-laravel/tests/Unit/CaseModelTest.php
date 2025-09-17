<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\CaseModel;
use App\Models\Profession;
use App\Models\TrainingType;
use App\Models\CaseType;
use App\Models\Specialty;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CaseModelTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_casts_arrays_correctly()
    {
        $case = CaseModel::create([
            'title_practice' => 'Teste',
            'checklist' => ['foo' => 'bar'],
            'physical_exams' => ['heart' => ['a' => 1]],
            'settings' => ['x' => 123],
        ]);
        $this->assertIsArray($case->checklist);
        $this->assertIsArray($case->physical_exams);
        $this->assertIsArray($case->settings);
    }

    /** @test */
    public function it_has_expected_fillable_fields()
    {
        $case = new CaseModel();
        $this->assertContains('title_practice', $case->getFillable());
        $this->assertContains('checklist', $case->getFillable());
        $this->assertContains('physical_exams', $case->getFillable());
        $this->assertContains('settings', $case->getFillable());
    }

    /** @test */
    public function it_has_relations()
    {
        $case = new CaseModel();
        $this->assertTrue(method_exists($case, 'profession'));
        $this->assertTrue(method_exists($case, 'trainingType'));
        $this->assertTrue(method_exists($case, 'caseType'));
        $this->assertTrue(method_exists($case, 'specialty'));
    }
} 