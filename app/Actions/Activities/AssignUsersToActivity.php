<?php

namespace App\Actions\Activities;

use App\Models\Activity;
use App\Models\User;

class AssignUsersToActivity
{
    public function handle(Activity $activity, array $userIds): void
    {
        $validUserIds = User::query()
            ->whereIn('id', $userIds)
            ->pluck('id')
            ->all();

        $activity->users()->syncWithoutDetaching($validUserIds);
    }
}
