<?php

namespace App\Services;

use App\Models\SystemLog;
use Illuminate\Support\Facades\Auth;

/**
 * Handles the logging of all system-level events and user actions.
 *
 * This service provides a centralized way to log actions, ensuring a
 * comprehensive audit trail is maintained for the application.
 */
class LoggerService
{
    /**
     * Logs a system event with before and after data.
     *
     * @param string $action The type of action performed (e.g., 'create', 'update', 'scan').
     * @param array|null $oldData The state of the data before the action.
     * @param array|null $newData The state of the data after the action.
     * @return void
     */
    public function log(string $action, ?array $oldData = null, ?array $newData = null): void
    {
        SystemLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'old_data' => $oldData,
            'new_data' => $newData,
        ]);
    }
}