<?php

namespace Tests\Feature\Livewire;

use App\Livewire\CompletedTasks;
use App\Livewire\CreateTask;
use App\Livewire\IndexTasks;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TaskFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_task_component_persists_task_and_emits_event()
    {
        Livewire::test(CreateTask::class)
            ->set('description', 'Buy milk')
            ->call('submit')
            ->assertDispatched('taskAdded')
            ->assertSet('description', '');

        $this->assertDatabaseHas('tasks', [
            'description' => 'Buy milk',
            'editing' => false,
            'deleted_at' => null,
        ]);
    }

    public function test_index_tasks_component_completes_task_and_emits_event()
    {
        $task = Task::create([
            'description' => 'Pay bills',
            'editing' => false,
            'completed_at' => null,
        ]);

        Livewire::test(IndexTasks::class)
            ->call('taskCompleted', $task->id)
            ->assertDispatched('taskCompleted');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
        ]);

        $this->assertNotNull(Task::find($task->id)->completed_at);
    }

    public function test_index_tasks_component_marks_task_as_editing_and_emits_event()
    {
        $task = Task::create([
            'description' => 'Refactor controller',
            'editing' => false,
            'completed_at' => null,
        ]);

        Livewire::test(IndexTasks::class)
            ->call('editTask', $task->id)
            ->assertDispatched('editingTask');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'editing' => true,
        ]);
    }

    public function test_completed_tasks_component_returns_task_and_emits_event()
    {
        $task = Task::create([
            'description' => 'Ship release',
            'editing' => false,
            'completed_at' => now()->toDateTimeString(),
        ]);

        Livewire::test(CompletedTasks::class)
            ->call('returnTask', $task->id)
            ->assertDispatched('taskReturned');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'completed_at' => null,
        ]);
    }
}
