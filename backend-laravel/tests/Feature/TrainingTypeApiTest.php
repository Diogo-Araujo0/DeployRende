<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\TrainingType;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TrainingTypeApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_training_type_via_api()
    {
        $payload = [
            'name' => 'Simulação',
        ];
        $response = $this->postJson('/api/v1/training-types', $payload);
        $response->assertStatus(201);
        $this->assertDatabaseHas('training_types', ['name' => 'Simulação']);
    }

    /** @test */
    public function it_can_list_training_types_via_api()
    {
        TrainingType::factory()->create(['name' => 'Presencial']);
        $response = $this->getJson('/api/v1/training-types');
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Presencial']);
    }

    /** @test */
    public function it_can_show_a_training_type_via_api()
    {
        $trainingType = TrainingType::factory()->create(['name' => 'Online']);
        $response = $this->getJson('/api/v1/training-types/' . $trainingType->id);
        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Online']);
    }

    /** @test */
    public function it_can_update_a_training_type_via_api()
    {
        $trainingType = TrainingType::factory()->create(['name' => 'Antigo']);
        $response = $this->putJson('/api/v1/training-types/' . $trainingType->id, [
            'name' => 'Atualizado',
        ]);
        $response->assertStatus(200);
        $this->assertDatabaseHas('training_types', ['name' => 'Atualizado']);
    }

    /** @test */
    public function it_can_delete_a_training_type_via_api()
    {
        $trainingType = TrainingType::factory()->create();
        $response = $this->deleteJson('/api/v1/training-types/' . $trainingType->id);
        $response->assertStatus(204);
        $this->assertDatabaseMissing('training_types', ['id' => $trainingType->id]);
    }
} 