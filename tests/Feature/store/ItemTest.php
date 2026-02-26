<?php

namespace Tests\Feature\store;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Department;
use App\Models\Audit;
use Database\Factories\DepartmentFactory;
class ItemTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function authenticated_user_can_create_item()
    {
        $user = User::factory()->create();
        $department = Department::factory()->create();

        $response = $this->actingAs($user)->post('/items', [
            'name' => 'Laptop',
            'code' => 'LP1001',
            'quantity' => 10,
            'department_id' => $department->id,
            'description' => 'High-end gaming laptop'
        ]);

        $response->assertRedirect(); // or assertStatus(302)

        $this->assertDatabaseHas('items', [
            'name' => 'Laptop',
            'code' => 'LP1001',
        ]);

        $this->assertDatabaseHas('audits', [
            'user_id' => $user->id,
            'action' => 'Created item'
        ]);
    }
}
