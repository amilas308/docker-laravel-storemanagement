<?php

namespace Tests\Feature\store;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Department;
use App\Models\Audit;

class DepartmentTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function authenticated_user_can_create_department()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/departments', [
            'name' => 'Engineering',
            // 'descripti' => 'Handles technical equipment'
        ]);

        $response->assertRedirect(); // or assertStatus(302)

        $this->assertDatabaseHas('departments', [
            'name' => 'Engineering',
        ]);

        $this->assertDatabaseHas('audits', [
            'user_id' => $user->id,
            'action' => 'Created department'
        ]);
    }
}
