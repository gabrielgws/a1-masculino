<?php

namespace App\Livewire\Admin\Activities;

use App\Actions\Activities\CreateActivity;
use Livewire\Component;

class Create extends Component
{
    public array $form = [
        'name' => '',
        'description' => '',
        'type' => '',
        'activity_date' => '',
        'points' => 0,
    ];

    protected function rules(): array
    {
        return [
            'form.name' => ['required', 'string', 'max:255'],
            'form.description' => ['nullable', 'string'],
            'form.type' => ['nullable', 'string', 'max:100'],
            'form.activity_date' => ['required', 'date'],
            'form.points' => ['required', 'integer', 'min:0'],
        ];
    }

    public function mount(): void
    {
        $this->authorizeAdmin();
    }

    public function save(CreateActivity $createActivity)
    {
        $this->authorizeAdmin();

        $validated = $this->validate();

        $createActivity->handle($validated['form'], auth()->user());

        session()->flash('status', 'Atividade criada com sucesso.');

        return $this->redirectRoute('admin.activities.index', navigate: true);
    }

    public function render()
    {
        $this->authorizeAdmin();

        return view('livewire.admin.activities.create')
            ->layout('layouts.app', ['title' => 'Nova atividade']);
    }

    protected function authorizeAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);
    }
}
