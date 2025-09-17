<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Profession;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProfessionApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_profession_via_api()
    {
        $payload = [
            'name' => 'Médico',
        ];
        $response = $this->postJson('/api/v1/professions', $payload);
        $response->assertStatus(201);
        $this->assertDatabaseHas('professions', ['name' => 'Médico']);
    }

    /** @test */
    public function it_can_list_professions_via_api()
    {
        Profession::factory()->create(['name' => 'Enfermeiro']);
        $response = $this->getJson('/api/v1/professions');
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Enfermeiro']);
    }

    /** @test */
    public function it_can_show_a_profession_via_api()
    {
        $profession = Profession::factory()->create(['name' => 'Farmacêutico']);
        $response = $this->getJson('/api/v1/professions/' . $profession->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Farmacêutico']);
    }

    /** @test */
    public function it_can_update_a_profession_via_api()
    {
        $profession = Profession::factory()->create(['name' => 'Antigo']);
        $response = $this->putJson('/api/v1/professions/' . $profession->id, [
            'name' => 'Atualizado',
        ]);
        $response->assertStatus(200);
        $this->assertDatabaseHas('professions', ['name' => 'Atualizado']);
    }

    /** @test */
    public function it_can_delete_a_profession_via_api()
    {
        $profession = Profession::factory()->create();
        $response = $this->deleteJson('/api/v1/professions/' . $profession->id);
        $response->assertStatus(204);
        $this->assertDatabaseMissing('professions', ['id' => $profession->id]);
    }
} 