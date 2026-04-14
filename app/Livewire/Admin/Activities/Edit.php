<?php

namespace App\Livewire\Admin\Activities;

use App\Actions\Activities\AssignUsersToActivity;
use App\Actions\Activities\RemoveUserFromActivity;
use App\Actions\Activities\UpdateActivity;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;

class Edit extends Component
{
    public Activity $activity;

    public array $form = [];

    public array $selectedUsers = [];

    #[Url(as: 'users', keep: true)]
    public string $userSearch = '';

    public function mount(Activity $activity): void
    {
        $this->authorizeAdmin();

        $this->activity = $activity;
        $this->form = [
            'name' => $activity->name,
            'description' => $activity->description ?? '',
            'type' => $activity->type ?? '',
            'activity_date' => $activity->activity_date->format('Y-m-d'),
            'points' => $activity->points,
        ];
    }

    protected function rules(): array
    {
        return [
            'form.name' => ['required', 'string', 'max:255'],
            'form.description' => ['nullable', 'string'],
            'form.type' => ['nullable', 'string', 'max:100'],
            'form.activity_date' => ['required', 'date'],
            'form.points' => ['required', 'integer', 'min:0'],
            'selectedUsers' => ['array'],
            'selectedUsers.*' => [
                'integer',
                Rule::exists('users', 'id')->where('participates_in_league', true),
            ],
        ];
    }

    public function save(UpdateActivity $updateActivity)
    {
        $this->authorizeAdmin();

        $validated = $this->validateOnlyForm();

        $updateActivity->handle($this->activity, $validated);

        session()->flash('status', 'Atividade atualizada com sucesso.');

        return $this->redirectRoute('admin.activities.index', navigate: true);
    }

    public function assignUsers(AssignUsersToActivity $assignUsersToActivity): void
    {
        $this->authorizeAdmin();

        $this->validate([
            'selectedUsers' => ['array'],
            'selectedUsers.*' => [
                'integer',
                Rule::exists('users', 'id')->where('participates_in_league', true),
            ],
        ]);

        $assignUsersToActivity->handle($this->activity, $this->selectedUsers);

        $this->selectedUsers = [];
        $this->activity->refresh();
        session()->flash('status', 'Usuarios atribuidos com sucesso.');
    }

    public function removeUser(int $userId, RemoveUserFromActivity $removeUserFromActivity): void
    {
        $this->authorizeAdmin();

        $removeUserFromActivity->handle($this->activity, $userId);

        $this->activity->refresh();
        session()->flash('status', 'Atribuicao removida com sucesso.');
    }

    protected function validateOnlyForm(): array
    {
        $validated = $this->validate([
            'form.name' => ['required', 'string', 'max:255'],
            'form.description' => ['nullable', 'string'],
            'form.type' => ['nullable', 'string', 'max:100'],
            'form.activity_date' => ['required', 'date'],
            'form.points' => ['required', 'integer', 'min:0'],
        ]);

        return $validated['form'];
    }

    public function render()
    {
        $this->authorizeAdmin();

        $assignedUserIds = $this->activity->users()
            ->pluck('users.id');

        return view('livewire.admin.activities.edit', [
            'availableUsers' => User::query()
                ->where('participates_in_league', true)
                ->whereNotIn('id', $assignedUserIds)
                ->when($this->userSearch, function ($query) {
                    $query->where(function ($nested) {
                        $nested->where('name', 'like', "%{$this->userSearch}%")
                            ->orWhere('email', 'like', "%{$this->userSearch}%");
                    });
                })
                ->orderBy('name')
                ->get(),
            'assignedUsers' => $this->activity->users()
                ->where('participates_in_league', true)
                ->orderBy('name')
                ->get(),
        ])->layout('layouts.app', ['title' => 'Editar atividade']);
    }

    protected function authorizeAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);
    }
}
