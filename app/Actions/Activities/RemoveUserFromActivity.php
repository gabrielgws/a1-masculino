<?php

namespace App\Actions\Activities;

use App\Models\Activity;

class RemoveUserFromActivity
{
    public function handle(Activity $activity, int $userId): void
    {
        $activity->users()->detach($userId);
    }
}
