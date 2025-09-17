<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\EvaluationCriterion;
use Illuminate\Foundation\Testing\RefreshDatabase;

class EvaluationCriterionApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_an_evaluation_criterion_via_api()
    {
        $payload = [
            // Adapte os campos conforme o fillable do EvaluationCriterion
        ];
        $response = $this->postJson('/api/v1/evaluation-criteria', $payload);
        $response->assertStatus(201);
        // $this->assertDatabaseHas('evaluation_criteria', [...]);
    }

    /** @test */
    public function it_can_list_evaluation_criteria_via_api()
    {
        EvaluationCriterion::factory()->create();
        $response = $this->getJson('/api/v1/evaluation-criteria');
        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_show_an_evaluation_criterion_via_api()
    {
        $criterion = EvaluationCriterion::factory()->create();
        $response = $this->getJson('/api/v1/evaluation-criteria/' . $criterion->id);
        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_update_an_evaluation_criterion_via_api()
    {
        $criterion = EvaluationCriterion::factory()->create();
        $response = $this->putJson('/api/v1/evaluation-criteria/' . $criterion->id, [
            // Adapte os campos para update
        ]);
        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_delete_an_evaluation_criterion_via_api()
    {
        $criterion = EvaluationCriterion::factory()->create();
        $response = $this->deleteJson('/api/v1/evaluation-criteria/' . $criterion->id);
        $response->assertStatus(204);
        $this->assertDatabaseMissing('evaluation_criteria', ['id' => $criterion->id]);
    }
} 