<?php

use App\Livewire\Admin\Activities\Create as CreateActivityPage;
use App\Livewire\Admin\Activities\Edit as EditActivityPage;
use App\Livewire\Admin\Activities\Index as ActivityIndexPage;
use App\Livewire\Admin\LeagueMembers\Index as LeagueMembersIndexPage;
use App\Livewire\Dashboard;
use App\Livewire\Dev\Users\Index as DevUsersIndexPage;
use App\Livewire\Public\RankingPage;
use App\Livewire\User\MyActivities;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/ranking', RankingPage::class)->name('ranking');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
    Route::get('minhas-atividades', MyActivities::class)->name('my-activities');
});

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('activities', ActivityIndexPage::class)->name('activities.index');
    Route::get('activities/create', CreateActivityPage::class)->name('activities.create');
    Route::get('activities/{activity}/edit', EditActivityPage::class)->name('activities.edit');
});

Route::middleware(['auth', 'verified', 'league-manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('league-members', LeagueMembersIndexPage::class)->name('league-members.index');
});

Route::middleware(['auth', 'verified', 'dev'])->prefix('dev')->name('dev.')->group(function () {
    Route::get('users', DevUsersIndexPage::class)->name('users.index');
});

require __DIR__.'/settings.php';
