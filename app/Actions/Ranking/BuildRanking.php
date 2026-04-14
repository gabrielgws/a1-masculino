<?php

namespace App\Actions\Ranking;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BuildRanking
{
    public function handle(int $perPage = 15, ?string $search = null): LengthAwarePaginator
    {
        return User::query()
            ->select('users.id', 'users.name')
            ->selectRaw('COALESCE(SUM(activities.points), 0) as total_points')
            ->selectRaw('COUNT(activity_user.activity_id) as activities_count')
            ->leftJoin('activity_user', 'activity_user.user_id', '=', 'users.id')
            ->leftJoin('activities', 'activities.id', '=', 'activity_user.activity_id')
            ->where('users.participates_in_league', true)
            ->when($search, fn ($query) => $query->where('users.name', 'like', "%{$search}%"))
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_points')
            ->orderByDesc('activities_count')
            ->orderBy('users.name')
            ->paginate($perPage);
    }
}
