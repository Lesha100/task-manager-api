<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_tasks_list(): void
    {
        Task::factory()->count(3)->create();

        $response = $this->getJson('/api/tasks');

        $response
            ->assertOk()
            ->assertJsonStructure([
                'data',
                'links',
                'meta',
            ]);
    }

    public function test_can_create_task(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Test task',
            'description' => 'Description',
            'priority' => TaskPriority::High->value,
            'status' => TaskStatus::Pending->value,
            'category' => 'Work',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('message', 'Task created successfully');

        $this->assertDatabaseHas('tasks', [
            'title' => 'Test task',
        ]);
    }

    public function test_validation_errors_when_required_fields_missing(): void
    {
        $response = $this->postJson('/api/tasks', []);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'title',
                'priority',
                'status',
            ]);
    }

    public function test_can_show_task(): void
    {
        $task = Task::factory()->create();

        $this->getJson("/api/tasks/{$task->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $task->id);
    }

    public function test_can_update_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => 'Updated title',
            'priority' => TaskPriority::Low->value,
            'status' => TaskStatus::Completed->value,
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('message', 'Task updated successfully');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated title',
        ]);
    }

    public function test_can_delete_task(): void
    {
        $task = Task::factory()->create();

        $this->deleteJson("/api/tasks/{$task->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Task deleted successfully');

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }
}
