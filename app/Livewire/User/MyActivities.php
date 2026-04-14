<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithPagination;

class MyActivities extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.user.my-activities', [
            'activities' => auth()->user()->activities()
                ->latest('activity_date')
                ->paginate(10),
        ])->layout('layouts.app', ['title' => 'Minhas atividades']);
    }
}
