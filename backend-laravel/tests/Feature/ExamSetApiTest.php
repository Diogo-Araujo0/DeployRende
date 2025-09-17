<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\ExamSet;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExamSetApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_an_exam_set_via_api()
    {
        $payload = [
            // Adapte os campos conforme o fillable do ExamSet
        ];
        $response = $this->postJson('/api/v1/exam-sets', $payload);
        $response->assertStatus(201);
        // $this->assertDatabaseHas('exam_sets', [...]); // Adapte conforme os campos
    }

    /** @test */
    public function it_can_list_exam_sets_via_api()
    {
        ExamSet::factory()->create();
        $response = $this->getJson('/api/v1/exam-sets');
        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_show_an_exam_set_via_api()
    {
        $examSet = ExamSet::factory()->create();
        $response = $this->getJson('/api/v1/exam-sets/' . $examSet->id);
        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_update_an_exam_set_via_api()
    {
        $examSet = ExamSet::factory()->create();
        $response = $this->putJson('/api/v1/exam-sets/' . $examSet->id, [
            // Adapte os campos para update
        ]);
        $response->assertStatus(200);
    }

    /** @test */
    public function it_can_delete_an_exam_set_via_api()
    {
        $examSet = ExamSet::factory()->create();
        $response = $this->deleteJson('/api/v1/exam-sets/' . $examSet->id);
        $response->assertStatus(204);
        $this->assertDatabaseMissing('exam_sets', ['id' => $examSet->id]);
    }
} 