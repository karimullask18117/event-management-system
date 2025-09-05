<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterAttendeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_and_prevent_duplicate_and_overbooking()
    {
        $event = Event::factory()->create(['max_capacity' => 1]);

        $resp1 = $this->postJson("/api/events/{$event->id}/register", [
            'name' => 'Alice',
            'email' => 'alice@example.com'
        ]);
        $resp1->assertStatus(201)->assertJsonFragment(['email' => 'alice@example.com']);

        $resp2 = $this->postJson("/api/events/{$event->id}/register", [
            'name' => 'Alice2',
            'email' => 'alice@example.com'
        ]);
        $resp2->assertStatus(409);

        $resp3 = $this->postJson("/api/events/{$event->id}/register", [
            'name' => 'Bob',
            'email' => 'bob@example.com'
        ]);
        $resp3->assertStatus(409);
    }
}
