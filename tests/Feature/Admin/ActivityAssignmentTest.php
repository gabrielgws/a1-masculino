<?php

use App\Livewire\Admin\Activities\Edit;
use App\Models\Activity;
use App\Models\User;
use Livewire\Livewire;

test('admin can assign an activity to multiple users', function () {
    $admin = User::factory()->admin()->create();
    $users = User::factory()->count(3)->user()->create();
    $activity = Activity::factory()->create();

    Livewire::actingAs($admin)
        ->test(Edit::class, ['activity' => $activity])
        ->set('selectedUsers', $users->modelKeys())
        ->call('assignUsers')
        ->assertHasNoErrors();

    expect($activity->users()->count())->toBe(3);
});

test('duplicate assignments are ignored', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->user()->create();
    $activity = Activity::factory()->create();

    $component = Livewire::actingAs($admin)
        ->test(Edit::class, ['activity' => $activity])
        ->set('selectedUsers', [$user->id]);

    $component->call('assignUsers')->assertHasNoErrors();
    $component->set('selectedUsers', [$user->id])->call('assignUsers')->assertHasNoErrors();

    expect($activity->users()->count())->toBe(1);
    $this->assertDatabaseCount('activity_user', 1);
});

test('admin can remove a user assignment from an activity', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->user()->create();
    $activity = Activity::factory()->create();
    $activity->users()->attach($user);

    Livewire::actingAs($admin)
        ->test(Edit::class, ['activity' => $activity])
        ->call('removeUser', $user->id)
        ->assertHasNoErrors();

    expect($activity->fresh()->users()->count())->toBe(0);
});

test('regular users cannot assign or remove users from activities', function () {
    $user = User::factory()->user()->create();
    $participant = User::factory()->user()->create();
    $activity = Activity::factory()->create();

    Livewire::actingAs($user)
        ->test(Edit::class, ['activity' => $activity])
        ->assertForbidden();

    expect($activity->fresh()->users()->count())->toBe(0);
});

test('assigning users only affects the current activity', function () {
    $admin = User::factory()->admin()->create();
    $participant = User::factory()->user()->create();
    $activity = Activity::factory()->create();
    $otherActivity = Activity::factory()->create();

    Livewire::actingAs($admin)
        ->test(Edit::class, ['activity' => $activity])
        ->set('selectedUsers', [$participant->id])
        ->call('assignUsers')
        ->assertHasNoErrors();

    expect($activity->fresh()->users()->pluck('users.id')->all())->toBe([$participant->id])
        ->and($otherActivity->fresh()->users()->count())->toBe(0);
});
