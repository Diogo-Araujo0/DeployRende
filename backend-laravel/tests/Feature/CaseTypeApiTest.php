<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\CaseType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CaseTypeApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_case_type_via_api()
    {
        $payload = [
            'name' => 'Emergência',
        ];
        $response = $this->postJson('/api/v1/case-types', $payload);
        $response->assertStatus(201);
        $this->assertDatabaseHas('case_types', ['name' => 'Emergência']);
    }

    /** @test */
    public function it_can_list_case_types_via_api()
    {
        CaseType::factory()->create(['name' => 'Consulta']);
        $response = $this->getJson('/api/v1/case-types');
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Consulta']);
    }

    /** @test */
    public function it_can_show_a_case_type_via_api()
    {
        $caseType = CaseType::factory()->create(['name' => 'Internamento']);
        $response = $this->getJson('/api/v1/case-types/' . $caseType->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Internamento']);
    }

    /** @test */
    public function it_can_update_a_case_type_via_api()
    {
        $caseType = CaseType::factory()->create(['name' => 'Antigo']);
        $response = $this->putJson('/api/v1/case-types/' . $caseType->id, [
            'name' => 'Atualizado',
        ]);
        $response->assertStatus(200);
        $this->assertDatabaseHas('case_types', ['name' => 'Atualizado']);
    }

    /** @test */
    public function it_can_delete_a_case_type_via_api()
    {
        $caseType = CaseType::factory()->create();
        $response = $this->deleteJson('/api/v1/case-types/' . $caseType->id);
        $response->assertStatus(204);
        $this->assertDatabaseMissing('case_types', ['id' => $caseType->id]);
    }
} 