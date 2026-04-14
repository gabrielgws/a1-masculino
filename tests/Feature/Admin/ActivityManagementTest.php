<?php

use App\Enums\UserRole;
use App\Livewire\Admin\Activities\Create;
use App\Livewire\Admin\Activities\Edit;
use App\Models\Activity;
use App\Models\User;
use Livewire\Livewire;

test('guests are redirected away from admin activity pages', function () {
    $response = $this->get(route('admin.activities.index'));

    $response->assertRedirect(route('login'));
});

test('regular users receive 403 on admin activity pages', function () {
    $user = User::factory()->create(['role' => UserRole::User]);

    $response = $this->actingAs($user)->get(route('admin.activities.index'));

    $response->assertForbidden();
});

test('admins can browse admin activity pages', function () {
    $admin = User::factory()->admin()->create();
    $activity = Activity::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.activities.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('admin.activities.create'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('admin.activities.edit', $activity))
        ->assertOk();
});

test('admin can create a valid activity', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(Create::class)
        ->set('form.name', 'Presenca 23/03/2026')
        ->set('form.description', 'Participacao no encontro semanal')
        ->set('form.type', 'presenca')
        ->set('form.activity_date', '2026-03-23')
        ->set('form.points', 10)
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('admin.activities.index'));

    $this->assertDatabaseHas('activities', [
        'name' => 'Presenca 23/03/2026',
        'type' => 'presenca',
        'points' => 10,
    ]);
});

test('invalid activity data is rejected', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(Create::class)
        ->set('form.name', '')
        ->set('form.activity_date', 'invalid-date')
        ->set('form.points', -5)
        ->call('save')
        ->assertHasErrors([
            'form.name' => 'required',
            'form.activity_date' => 'date',
            'form.points' => 'min',
        ]);

    expect(Activity::count())->toBe(0);
});

test('admin can edit an activity', function () {
    $admin = User::factory()->admin()->create();
    $activity = Activity::factory()->create([
        'name' => 'Atividade antiga',
        'points' => 5,
    ]);

    Livewire::actingAs($admin)
        ->test(Edit::class, ['activity' => $activity])
        ->set('form.name', 'Atividade atualizada')
        ->set('form.points', 25)
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('admin.activities.index'));

    $activity->refresh();

    expect($activity->name)->toBe('Atividade atualizada')
        ->and($activity->points)->toBe(25);
});

test('guests cannot interact with admin livewire activity components', function () {
    $activity = Activity::factory()->create();

    Livewire::test(Create::class)
        ->assertForbidden();

    Livewire::test(Edit::class, ['activity' => $activity])
        ->assertForbidden();
});

test('regular users cannot interact with admin livewire activity components', function () {
    $user = User::factory()->create(['role' => UserRole::User]);
    $activity = Activity::factory()->create();

    Livewire::actingAs($user)
        ->test(Create::class)
        ->assertForbidden();

    Livewire::actingAs($user)
        ->test(Edit::class, ['activity' => $activity])
        ->assertForbidden();
});

test('editing one activity does not alter another activity', function () {
    $admin = User::factory()->admin()->create();
    $activity = Activity::factory()->create([
        'name' => 'Atividade alvo',
        'points' => 5,
    ]);
    $otherActivity = Activity::factory()->create([
        'name' => 'Atividade intacta',
        'points' => 99,
    ]);

    Livewire::actingAs($admin)
        ->test(Edit::class, ['activity' => $activity])
        ->set('form.name', 'Atividade alterada')
        ->set('form.points', 12)
        ->call('save')
        ->assertHasNoErrors();

    expect($activity->fresh()->name)->toBe('Atividade alterada')
        ->and($activity->fresh()->points)->toBe(12)
        ->and($otherActivity->fresh()->name)->toBe('Atividade intacta')
        ->and($otherActivity->fresh()->points)->toBe(99);
});
