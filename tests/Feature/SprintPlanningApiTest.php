<?php

use App\Models\Sprint;
use App\Models\SprintTask;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated users can create and list sprints', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->postJson('/api/sprints', [
        'name' => 'SPRINT JULHO-02',
        'start_date' => '2026-07-16',
        'end_date' => '2026-07-31',
        'total_hours' => 70,
    ])->assertCreated();

    $this->getJson('/api/sprints')
        ->assertSuccessful()
        ->assertJsonCount(1)
        ->assertJsonPath('0.name', 'SPRINT JULHO-02');
});

test('authenticated users can create and list tasks', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->postJson('/api/tasks', [
        'code' => 'KC-728',
        'title' => 'Implementar modulo de relatorios',
    ])->assertCreated();

    $this->getJson('/api/tasks')
        ->assertSuccessful()
        ->assertJsonCount(1)
        ->assertJsonPath('0.code', 'KC-728');
});

test('authenticated users can create, update and delete sprint tasks', function () {
    $user = User::factory()->create();
    $owner = User::factory()->create();
    $sprint = Sprint::factory()->create(['total_hours' => 70]);
    $task = Task::factory()->create(['code' => 'KC-700']);

    $this->actingAs($user);

    $created = $this->postJson('/api/sprint-tasks', [
        'sprint_id' => $sprint->id,
        'task_id' => $task->id,
        'user_id' => $owner->id,
        'hours' => 7,
        'is_herdado' => true,
        'is_extra' => false,
    ])->assertCreated();

    $sprintTaskId = $created->json('id');

    $this->putJson("/api/sprint-tasks/{$sprintTaskId}", [
        'hours' => 10,
        'is_herdado' => false,
        'is_extra' => true,
    ])->assertSuccessful()
        ->assertJsonPath('hours', 10)
        ->assertJsonPath('is_extra', true);

    $this->deleteJson("/api/sprint-tasks/{$sprintTaskId}")
        ->assertNoContent();

    expect(SprintTask::query()->whereKey($sprintTaskId)->exists())->toBeFalse();
});

test('show sprint endpoint returns aggregated metrics including overload users', function () {
    $authUser = User::factory()->create();
    $overloadedUser = User::factory()->create(['name' => 'Dev Overload']);
    $sprint = Sprint::factory()->create(['total_hours' => 10]);
    $task = Task::factory()->create(['code' => 'KC-999']);

    SprintTask::factory()->create([
        'sprint_id' => $sprint->id,
        'task_id' => $task->id,
        'user_id' => $overloadedUser->id,
        'hours' => 20,
        'is_herdado' => false,
        'is_extra' => false,
    ]);

    $this->actingAs($authUser);

    $response = $this->getJson("/api/sprints/{$sprint->id}")
        ->assertSuccessful()
        ->assertJsonPath('metrics.distributed_hours', 20)
        ->assertJsonPath('metrics.available_hours', 0);

    $users = collect($response->json('metrics.users'));
    $targetUser = $users->firstWhere('id', $overloadedUser->id);

    expect($targetUser)->not->toBeNull()
        ->and($targetUser['status'])->toBe('overload');
});

test('authenticated users can configure capacity by developer for a sprint', function () {
    $authUser = User::factory()->create();
    $devOne = User::factory()->create(['name' => 'Dev One']);
    $devTwo = User::factory()->create(['name' => 'Dev Two']);
    $sprint = Sprint::factory()->create(['total_hours' => 70]);
    $taskOne = Task::factory()->create(['code' => 'KC-730']);
    $taskTwo = Task::factory()->create(['code' => 'KC-731']);

    SprintTask::factory()->create([
        'sprint_id' => $sprint->id,
        'task_id' => $taskOne->id,
        'user_id' => $devOne->id,
        'hours' => 30,
    ]);

    SprintTask::factory()->create([
        'sprint_id' => $sprint->id,
        'task_id' => $taskTwo->id,
        'user_id' => $devTwo->id,
        'hours' => 30,
    ]);

    $this->actingAs($authUser);

    $response = $this->putJson("/api/sprints/{$sprint->id}/capacities", [
        'capacities' => [
            ['user_id' => $devOne->id, 'capacity_hours' => 35],
            ['user_id' => $devTwo->id, 'capacity_hours' => 20],
        ],
    ])->assertSuccessful();

    $users = collect($response->json('metrics.users'));
    $first = $users->firstWhere('id', $devOne->id);
    $second = $users->firstWhere('id', $devTwo->id);

    expect($first)->not->toBeNull()
        ->and($first['capacity'])->toBe(35)
        ->and($first['status'])->toBe('warning')
        ->and($second)->not->toBeNull()
        ->and($second['capacity'])->toBe(20)
        ->and($second['status'])->toBe('overload');
});
