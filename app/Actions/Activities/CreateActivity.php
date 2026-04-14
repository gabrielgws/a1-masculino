<?php

namespace App\Actions\Activities;

use App\Models\Activity;
use App\Models\User;

class CreateActivity
{
    public function handle(array $data, User $creator): Activity
    {
        return Activity::create([
            'name' => $data['name'],
            'description' => $data['description'] ?: null,
            'type' => $data['type'] ?: null,
            'activity_date' => $data['activity_date'],
            'points' => $data['points'],
            'created_by' => $creator->id,
        ]);
    }
}
