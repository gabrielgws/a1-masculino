<?php

use App\Enums\UserRole;
use App\Models\Activity;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('admins see administrative metrics on the dashboard', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->user()->create();

    $activity = Activity::factory()->create(['points' => 15]);
    $activity->users()->attach($user);

    $this->actingAs($admin);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
    $response->assertSee('Total de usuarios');
    $response->assertSee('Top 5 do ranking');
    $response->assertSee('Nova atividade');
    $response->assertSee('Gerenciar participantes');
});

test('regular users see only their own league summary on the dashboard', function () {
    $user = User::factory()->create(['role' => UserRole::User]);
    $otherUser = User::factory()->user()->create();

    $myActivity = Activity::factory()->create(['points' => 12]);
    $myActivity->users()->attach($user);

    $otherActivity = Activity::factory()->create(['points' => 30]);
    $otherActivity->users()->attach($otherUser);

    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
    $response->assertSee('Minha pontuacao total');
    $response->assertSee('12 pontos');
    $response->assertDontSee('Total de usuarios');
});
