<?php

use App\Models\Sprint;
use App\Models\SprintTask;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated users can create a responsible team member', function () {
    $authUser = User::factory()->create();
    $this->actingAs($authUser);

    $this->postJson('/api/team-members', [
        'name' => 'Novo Responsavel',
        'email' => 'novo.responsavel@example.com',
        'password' => 'secret123',
    ])->assertCreated()
        ->assertJsonPath('name', 'Novo Responsavel');

    expect(User::query()->where('email', 'novo.responsavel@example.com')->exists())->toBeTrue();
});

test('removing responsible sends assigned tasks to backlog', function () {
    $authUser = User::factory()->create();
    $member = User::factory()->create();
    $sprint = Sprint::factory()->create();
    $task = Task::factory()->create();
    $sprintTask = SprintTask::factory()->create([
        'sprint_id' => $sprint->id,
        'task_id' => $task->id,
        'user_id' => $member->id,
    ]);

    $this->actingAs($authUser);

    $this->deleteJson("/api/team-members/{$member->id}", [
        'move_to_backlog' => true,
    ])->assertNoContent();

    $sprintTask->refresh();

    expect($sprintTask->user_id)->toBeNull()
        ->and(User::query()->whereKey($member->id)->exists())->toBeFalse();
});

test('can deactivate and reactivate a responsible member', function () {
    $authUser = User::factory()->create();
    $member = User::factory()->create(['is_active' => true]);
    $sprint = Sprint::factory()->create();
    $task = Task::factory()->create();
    $sprintTask = SprintTask::factory()->create([
        'sprint_id' => $sprint->id,
        'task_id' => $task->id,
        'user_id' => $member->id,
    ]);

    $this->actingAs($authUser);

    $this->putJson("/api/team-members/{$member->id}/status", [
        'is_active' => false,
    ])->assertSuccessful();

    $member->refresh();
    $sprintTask->refresh();

    expect($member->is_active)->toBeFalse()
        ->and($sprintTask->user_id)->toBeNull();

    $this->putJson("/api/team-members/{$member->id}/status", [
        'is_active' => true,
    ])->assertSuccessful();

    expect($member->fresh()->is_active)->toBeTrue();
});
