<?php

use App\Livewire\Admin\Activities\Edit;
use App\Livewire\Admin\LeagueMembers\Index;
use App\Models\Activity;
use App\Models\User;
use Livewire\Livewire;

test('guests are redirected away from league management page', function () {
    $this->get(route('admin.league-members.index'))
        ->assertRedirect(route('login'));
});

test('regular users cannot access league management page', function () {
    $user = User::factory()->user()->create();

    $this->actingAs($user)
        ->get(route('admin.league-members.index'))
        ->assertForbidden();

    Livewire::actingAs($user)
        ->test(Index::class)
        ->assertForbidden();
});

test('admin can add and remove any user from the league including themselves', function () {
    $admin = User::factory()->admin()->outOfLeague()->create();
    $participant = User::factory()->user()->outOfLeague()->create();

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->call('addToLeague', $admin->id)
        ->call('addToLeague', $participant->id)
        ->assertHasNoErrors();

    expect($admin->fresh()->participates_in_league)->toBeTrue()
        ->and($participant->fresh()->participates_in_league)->toBeTrue();

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->call('removeFromLeague', $participant->id)
        ->assertHasNoErrors();

    expect($participant->fresh()->participates_in_league)->toBeFalse();
});

test('users outside the league do not appear in ranking and cannot be assigned to activities', function () {
    $admin = User::factory()->admin()->create();
    $participant = User::factory()->user()->create(['name' => 'Participante ativo']);
    $outsideUser = User::factory()->user()->outOfLeague()->create(['name' => 'Fora da liga']);
    $activity = Activity::factory()->create(['points' => 10]);

    $activity->users()->attach([$participant->id, $outsideUser->id]);

    $this->get(route('ranking'))
        ->assertOk()
        ->assertSee('Participante ativo')
        ->assertDontSee('Fora da liga');

    Livewire::actingAs($admin)
        ->test(Edit::class, ['activity' => $activity])
        ->assertSee('Participante ativo')
        ->assertDontSee('Fora da liga');
});

test('admin and dev can reset the league and regular users cannot', function () {
    $admin = User::factory()->admin()->create();
    $dev = User::factory()->dev()->create();
    $user = User::factory()->user()->create();
    $participant = User::factory()->user()->create();
    $activity = Activity::factory()->create(['points' => 20]);

    $activity->users()->attach($participant);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->assertForbidden();

    Livewire::actingAs($admin)
        ->test(Index::class)
        ->call('resetLeague')
        ->assertHasNoErrors();

    expect($activity->fresh()->users()->count())->toBe(0);

    $activity->users()->attach($participant);

    Livewire::actingAs($dev)
        ->test(Index::class)
        ->call('resetLeague')
        ->assertHasNoErrors();

    expect($activity->fresh()->users()->count())->toBe(0);
});
