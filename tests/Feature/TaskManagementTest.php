<?php

namespace Tests\Feature;

use App\Models\Task;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    public function test_tasks_index_page_loads_with_existing_tasks(): void
    {
        Task::factory()->create([
            'title' => 'Prepare project roadmap',
            'status' => Task::STATUS_IN_PROGRESS,
        ]);

        $response = $this->get(route('tasks.index'));

        $response
            ->assertOk()
            ->assertSee('Prepare project roadmap')
            ->assertSee('In Progress');
    }

    public function test_user_can_create_a_task(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title' => 'Review pull requests',
            'description' => 'Review and merge urgent PRs for release.',
            'status' => Task::STATUS_PENDING,
            'due_date' => now()->addDays(2)->toDateString(),
        ]);

        $response
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('success', 'Task created successfully.');

        $this->assertDatabaseHas('tasks', [
            'title' => 'Review pull requests',
            'status' => Task::STATUS_PENDING,
        ]);
    }

    public function test_task_store_validates_required_and_allowed_values(): void
    {
        $response = $this->from(route('tasks.create'))->post(route('tasks.store'), [
            'title' => '',
            'status' => 'archived',
            'due_date' => 'not-a-date',
        ]);

        $response
            ->assertRedirect(route('tasks.create'))
            ->assertSessionHasErrors(['title', 'status', 'due_date']);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_user_can_update_task_details_and_status(): void
    {
        $task = Task::factory()->pending()->create([
            'title' => 'Write QA checklist',
        ]);

        $response = $this->put(route('tasks.update', $task), [
            'title' => 'Write complete QA checklist',
            'description' => 'Include UI, API, and regression scenarios.',
            'status' => Task::STATUS_COMPLETED,
            'due_date' => now()->addWeek()->toDateString(),
        ]);

        $response
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('success', 'Task updated successfully.');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Write complete QA checklist',
            'status' => Task::STATUS_COMPLETED,
        ]);
    }

    public function test_user_can_delete_a_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->delete(route('tasks.destroy', $task));

        $response
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas('success', 'Task deleted successfully.');

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }
}
