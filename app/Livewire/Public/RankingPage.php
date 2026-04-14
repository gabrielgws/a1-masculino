<?php

namespace App\Livewire\Public;

use App\Actions\Ranking\BuildRanking;
use App\Models\User;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class RankingPage extends Component
{
    use WithPagination;

    #[Url(as: 'q', keep: true)]
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render(BuildRanking $buildRanking)
    {
        $ranking = $buildRanking->handle(
            User::query()->where('participates_in_league', true)->count() ?: 1,
            $this->search
        );

        return view('livewire.public.ranking-page', [
            'ranking' => $ranking,
        ])->layout('layouts.public', ['title' => 'Ranking da Liga']);
    }
}
