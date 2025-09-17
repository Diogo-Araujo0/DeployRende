<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\ExamSet;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExamSetTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_has_profession_relation()
    {
        $examSet = new ExamSet();
        $this->assertTrue(method_exists($examSet, 'profession'));
    }
} 