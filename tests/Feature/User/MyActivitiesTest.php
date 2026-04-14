<?php

use App\Models\Activity;
use App\Models\User;

test('users can see only their assigned activities', function () {
    $user = User::factory()->user()->create(['name' => 'Gabriel']);
    $otherUser = User::factory()->user()->create(['name' => 'Guilherme']);

    $myActivity = Activity::factory()->create(['name' => 'Presenca Gabriel', 'points' => 10]);
    $myActivity->users()->attach($user);

    $otherActivity = Activity::factory()->create(['name' => 'Presenca Guilherme', 'points' => 50]);
    $otherActivity->users()->attach($otherUser);

    $response = $this->actingAs($user)->get(route('my-activities'));

    $response->assertOk();
    $response->assertSee('Presenca Gabriel');
    $response->assertDontSee('Presenca Guilherme');
});

test('admins can also see their own assigned activities', function () {
    $admin = User::factory()->admin()->create([
        'name' => 'Admin Participante',
        'participates_in_league' => true,
    ]);
    $otherUser = User::factory()->user()->create();

    $adminActivity = Activity::factory()->create(['name' => 'Atividade do Admin', 'points' => 15]);
    $adminActivity->users()->attach($admin);

    $otherActivity = Activity::factory()->create(['name' => 'Atividade de Outro Usuario', 'points' => 30]);
    $otherActivity->users()->attach($otherUser);

    $response = $this->actingAs($admin)->get(route('my-activities'));

    $response->assertOk();
    $response->assertSee('Atividade do Admin');
    $response->assertDontSee('Atividade de Outro Usuario');
});

test('guests are redirected from my activities page', function () {
    $response = $this->get(route('my-activities'));

    $response->assertRedirect(route('login'));
});
