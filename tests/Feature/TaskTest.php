<?php

use App\Models\Task;
use App\Models\User;

test('authenticated user can view tasks page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('tasks.index'));

    $response->assertOk();
});

test('authenticated user can create a task', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('tasks.store'), [
        'title' => 'Write integration tests',
        'due_date' => '2026-03-20',
    ]);

    $response->assertRedirect(route('tasks.index'));

    $this->assertDatabaseHas('tasks', [
        'user_id' => $user->id,
        'title' => 'Write integration tests',
        'due_date' => '2026-03-20 00:00:00',
        'is_done' => 0,
    ]);
});

test('user can toggle own task status', function () {
    $user = User::factory()->create();
    $task = Task::create([
        'user_id' => $user->id,
        'title' => 'Toggle me',
        'is_done' => false,
    ]);

    $response = $this->actingAs($user)->patch(route('tasks.toggle', $task));

    $response->assertRedirect(route('tasks.index'));
    expect($task->fresh()->is_done)->toBeTrue();
});

test('user cannot toggle another users task', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();

    $task = Task::create([
        'user_id' => $owner->id,
        'title' => 'Private task',
        'is_done' => false,
    ]);

    $this->actingAs($intruder)
        ->patch(route('tasks.toggle', $task))
        ->assertForbidden();

    expect($task->fresh()->is_done)->toBeFalse();
});

test('user can delete own task', function () {
    $user = User::factory()->create();

    $task = Task::create([
        'user_id' => $user->id,
        'title' => 'Delete me',
        'is_done' => false,
    ]);

    $response = $this->actingAs($user)->delete(route('tasks.destroy', $task));

    $response->assertRedirect(route('tasks.index'));
    $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
});
