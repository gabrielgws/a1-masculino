<?php

use App\Enums\UserRole;
use App\Livewire\Dev\Users\Index;
use App\Models\User;
use Livewire\Livewire;

test('guests are redirected away from dev user management page', function () {
    $this->get(route('dev.users.index'))
        ->assertRedirect(route('login'));
});

test('admins and regular users cannot access dev user management page', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->user()->create();

    $this->actingAs($admin)
        ->get(route('dev.users.index'))
        ->assertForbidden();

    $this->actingAs($user)
        ->get(route('dev.users.index'))
        ->assertForbidden();
});

test('dev can list registered users and toggle admin role', function () {
    $dev = User::factory()->dev()->create();
    $user = User::factory()->user()->create(['name' => 'Usuario comum']);
    $admin = User::factory()->admin()->create(['name' => 'Admin alvo']);

    Livewire::actingAs($dev)
        ->test(Index::class)
        ->assertOk()
        ->assertSee('Usuario comum')
        ->assertSee('Admin alvo')
        ->call('promoteToAdmin', $user->id)
        ->call('demoteToUser', $admin->id)
        ->assertHasNoErrors();

    expect($user->fresh()->role)->toBe(UserRole::Admin)
        ->and($admin->fresh()->role)->toBe(UserRole::User);
});

test('dev role cannot be removed through the user management page', function () {
    $dev = User::factory()->dev()->create();
    $otherDev = User::factory()->dev()->create();

    Livewire::actingAs($dev)
        ->test(Index::class)
        ->call('demoteToUser', $otherDev->id)
        ->assertForbidden();

    expect($otherDev->fresh()->role)->toBe(UserRole::Dev);
});
