<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Specialty;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SpecialtyApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_specialty_via_api()
    {
        $payload = [
            'name' => 'Cardiologia',
        ];
        $response = $this->postJson('/api/v1/specialties', $payload);
        $response->assertStatus(201);
        $this->assertDatabaseHas('specialties', ['name' => 'Cardiologia']);
    }

    /** @test */
    public function it_can_list_specialties_via_api()
    {
        Specialty::factory()->create(['name' => 'Pediatria']);
        $response = $this->getJson('/api/v1/specialties');
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Pediatria']);
    }

    /** @test */
    public function it_can_show_a_specialty_via_api()
    {
        $specialty = Specialty::factory()->create(['name' => 'Dermatologia']);
        $response = $this->getJson('/api/v1/specialties/' . $specialty->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Dermatologia']);
    }

    /** @test */
    public function it_can_update_a_specialty_via_api()
    {
        $specialty = Specialty::factory()->create(['name' => 'Antiga']);
        $response = $this->putJson('/api/v1/specialties/' . $specialty->id, [
            'name' => 'Atualizada',
        ]);
        $response->assertStatus(200);
        $this->assertDatabaseHas('specialties', ['name' => 'Atualizada']);
    }

    /** @test */
    public function it_can_delete_a_specialty_via_api()
    {
        $specialty = Specialty::factory()->create();
        $response = $this->deleteJson('/api/v1/specialties/' . $specialty->id);
        $response->assertStatus(204);
        $this->assertDatabaseMissing('specialties', ['id' => $specialty->id]);
    }
} 