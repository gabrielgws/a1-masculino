<?php

namespace App\Actions\Activities;

use App\Models\Activity;

class UpdateActivity
{
    public function handle(Activity $activity, array $data): Activity
    {
        $activity->update([
            'name' => $data['name'],
            'description' => $data['description'] ?: null,
            'type' => $data['type'] ?: null,
            'activity_date' => $data['activity_date'],
            'points' => $data['points'],
        ]);

        return $activity->refresh();
    }
}
