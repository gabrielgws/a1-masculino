<?php

namespace App\Livewire\Admin\Activities;

use App\Models\Activity;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    #[Url(as: 'q', keep: true)]
    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function delete(int $activityId): void
    {
        Activity::query()->findOrFail($activityId)->delete();

        session()->flash('status', 'Atividade removida com sucesso.');
    }

    public function render()
    {
        return view('livewire.admin.activities.index', [
            'activities' => Activity::query()
                ->with('creator')
                ->withCount('users')
                ->when($this->search, fn ($query) => $query->where('name', 'like', "%{$this->search}%"))
                ->latest('activity_date')
                ->paginate(10),
        ])->layout('layouts.app', ['title' => 'Atividades']);
    }
}
