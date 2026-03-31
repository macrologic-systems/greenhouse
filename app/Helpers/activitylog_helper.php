<?php

use App\Models\ActivityLog;

function log_activity($activity, $userId = null)
{
    $model = new ActivityLog();

    $model->insert([
        'user_id'   => $userId ?? session()->get('user_id'),
        'activity'  => $activity,
        'timestamp' => date('Y-m-d H:i:s'),
    ]);
}