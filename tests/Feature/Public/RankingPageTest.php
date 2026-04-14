<?php

use App\Actions\Ranking\BuildRanking;
use App\Models\Activity;
use App\Models\User;

test('ranking page is publicly accessible', function () {
    $response = $this->get(route('ranking'));

    $response->assertOk();
    $response->assertSee('Ranking da Liga');
});

test('ranking is ordered by points, assignment count and name', function () {
    $ana = User::factory()->user()->create(['name' => 'Ana']);
    $bruno = User::factory()->user()->create(['name' => 'Bruno']);
    $carla = User::factory()->user()->create(['name' => 'Carla']);

    $a1 = Activity::factory()->create(['points' => 20]);
    $a2 = Activity::factory()->create(['points' => 10]);
    $a3 = Activity::factory()->create(['points' => 15]);
    $a4 = Activity::factory()->create(['points' => 15]);

    $a1->users()->attach($ana);
    $a2->users()->attach($ana);
    $a3->users()->attach($bruno);
    $a4->users()->attach($bruno);
    $a1->users()->attach($carla);
    $a2->users()->attach($carla);

    $ranking = app(BuildRanking::class)->handle(10)->getCollection();

    expect($ranking->pluck('name')->all())->toBe(['Ana', 'Bruno', 'Carla']);
});

test('ranking never exposes user emails', function () {
    $user = User::factory()->user()->create(['email' => 'privado@example.com']);
    $activity = Activity::factory()->create(['points' => 10]);
    $activity->users()->attach($user);

    $response = $this->get(route('ranking'));

    $response->assertOk();
    $response->assertDontSee('privado@example.com');
});

test('ranking page lists all league participants without limiting to 10 users', function () {
    $users = User::factory()
        ->count(12)
        ->sequence(fn ($sequence) => ['name' => "Usuario {$sequence->index}"])
        ->user()
        ->create();

    $activity = Activity::factory()->create(['points' => 1]);
    $activity->users()->attach($users->modelKeys());

    $response = $this->get(route('ranking'));

    $response->assertOk();

    foreach ($users as $user) {
        $response->assertSee($user->name);
    }
});
