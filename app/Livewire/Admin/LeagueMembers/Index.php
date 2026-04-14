<?php

namespace App\Livewire\Admin\LeagueMembers;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\Component;

class Index extends Component
{
    #[Url(as: 'q', keep: true)]
    public string $search = '';

    public function addToLeague(int $userId): void
    {
        $this->authorizeLeagueManager();

        $user = User::query()->findOrFail($userId);

        $user->update(['participates_in_league' => true]);

        $this->dispatch('league-toast', message: "{$user->name} foi adicionado na liga.");
    }

    public function removeFromLeague(int $userId): void
    {
        $this->authorizeLeagueManager();

        $user = User::query()->findOrFail($userId);

        DB::transaction(function () use ($user): void {
            $user->activities()->detach();
            $user->update(['participates_in_league' => false]);
        });

        $this->dispatch('league-toast', message: "{$user->name} foi removido da liga.");
    }

    public function resetLeague(): void
    {
        $this->authorizeLeagueManager();

        Activity::query()->eachById(
            fn (Activity $activity) => $activity->users()->detach()
        );

        $this->dispatch('league-toast', message: 'Liga resetada com sucesso.');
    }

    public function render()
    {
        $this->authorizeLeagueManager();

        return view('livewire.admin.league-members.index', [
            'users' => User::query()
                ->when($this->search, function ($query) {
                    $query->where(function ($nested) {
                        $nested->where('name', 'like', "%{$this->search}%")
                            ->orWhere('email', 'like', "%{$this->search}%");
                    });
                })
                ->orderByDesc('participates_in_league')
                ->orderBy('name')
                ->get(),
        ])->layout('layouts.app', ['title' => 'Participantes da liga']);
    }

    protected function authorizeLeagueManager(): void
    {
        abort_unless(auth()->check() && auth()->user()->canManageLeague(), 403);
    }
}
