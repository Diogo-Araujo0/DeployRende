<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\EvaluationCriterion;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EvaluationCriterionTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_be_instantiated()
    {
        $criterion = new EvaluationCriterion();
        $this->assertInstanceOf(EvaluationCriterion::class, $criterion);
    }
} 