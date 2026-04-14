<?php

namespace App\Livewire\Dev\Users;

use App\Enums\UserRole;
use App\Models\User;
use Livewire\Component;

class Index extends Component
{
    public function promoteToAdmin(int $userId): void
    {
        $this->authorizeDev();

        $user = User::query()->findOrFail($userId);

        abort_if($user->isDev(), 403);

        $user->update([
            'role' => UserRole::Admin,
            'participates_in_league' => false,
        ]);

        $user->activities()->detach();

        session()->flash('status', "{$user->name} agora e admin.");
    }

    public function demoteToUser(int $userId): void
    {
        $this->authorizeDev();

        $user = User::query()->findOrFail($userId);

        abort_if($user->isDev(), 403);

        $user->update([
            'role' => UserRole::User,
            'participates_in_league' => true,
        ]);

        session()->flash('status', "{$user->name} voltou para usuario.");
    }

    public function render()
    {
        $this->authorizeDev();

        return view('livewire.dev.users.index', [
            'users' => User::query()
                ->orderByRaw("CASE WHEN role = 'dev' THEN 0 WHEN role = 'admin' THEN 1 ELSE 2 END")
                ->orderBy('name')
                ->get(),
        ])->layout('layouts.app', ['title' => 'Usuarios']);
    }

    protected function authorizeDev(): void
    {
        abort_unless(auth()->check() && auth()->user()->isDev(), 403);
    }
}
