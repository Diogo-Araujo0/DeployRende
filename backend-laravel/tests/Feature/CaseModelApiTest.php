<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\CaseModel;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CaseModelApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Se necessário, seeders ou autenticação podem ser configurados aqui
    }

    /** @test */
    public function it_can_create_a_case_via_api()
    {
        $payload = [
            'title_practice' => 'Novo Caso',
            'checklist' => ['foo' => 'bar'],
            'physical_exams' => ['heart' => ['a' => 1]],
            'settings' => ['x' => 123],
        ];
        $response = $this->postJson('/api/v1/cases', $payload);
        $response->assertStatus(201);
        $this->assertDatabaseHas('cases', ['title_practice' => 'Novo Caso']);
    }

    /** @test */
    public function it_can_list_cases_via_api()
    {
        CaseModel::factory()->create(['title_practice' => 'Listar Caso']);
        $response = $this->getJson('/api/v1/cases');
        $response->assertStatus(200)
            ->assertJsonFragment(['title_practice' => 'Listar Caso']);
    }

    /** @test */
    public function it_can_show_a_case_via_api()
    {
        $case = CaseModel::factory()->create(['title_practice' => 'Ver Caso']);
        $response = $this->getJson('/api/v1/cases/' . $case->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['title_practice' => 'Ver Caso']);
    }

    /** @test */
    public function it_can_update_a_case_via_api()
    {
        $case = CaseModel::factory()->create(['title_practice' => 'Antigo']);
        $response = $this->putJson('/api/v1/cases/' . $case->id, [
            'title_practice' => 'Atualizado',
        ]);
        $response->assertStatus(200);
        $this->assertDatabaseHas('cases', ['title_practice' => 'Atualizado']);
    }

    /** @test */
    public function it_can_delete_a_case_via_api()
    {
        $case = CaseModel::factory()->create();
        $response = $this->deleteJson('/api/v1/cases/' . $case->id);
        $response->assertStatus(204);
        $this->assertDatabaseMissing('cases', ['id' => $case->id]);
    }
} 