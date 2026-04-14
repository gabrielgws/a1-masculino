<?php

namespace App\Livewire;

use App\Actions\Ranking\BuildRanking;
use App\Enums\UserRole;
use App\Models\Activity;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();

        if ($user->canManageLeague()) {
            return view('livewire.dashboard', [
                'mode' => $user->role,
                'stats' => [
                    'users' => User::count(),
                    'activities' => Activity::count(),
                    'participants' => User::query()->where('participates_in_league', true)->count(),
                ],
                'topRanking' => app(BuildRanking::class)->handle(5),
            ])->layout('layouts.app', ['title' => 'Dashboard']);
        }

        $activities = $user->activities()
            ->latest('activity_date')
            ->take(5)
            ->get();

        $ranking = app(BuildRanking::class)->handle(
            User::query()->where('participates_in_league', true)->count() ?: 1
        )->getCollection();

        $position = $ranking->search(fn ($entry) => (int) $entry->id === $user->id);

        return view('livewire.dashboard', [
            'mode' => UserRole::User,
            'stats' => [
                'points' => (int) $user->activities()->sum('points'),
                'activities' => $user->activities()->count(),
                'position' => $position === false ? null : $position + 1,
            ],
            'latestActivities' => $activities,
        ])->layout('layouts.app', ['title' => 'Dashboard']);
    }
}
