<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Consultation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ConsultationFactoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_consultation_factory_creates_consultation()
    {
        $user = User::factory()->create();
        $consultation = Consultation::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('consultations', [
            'id' => $consultation->id,
        ]);
    }
}
