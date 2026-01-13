<?php

namespace App\Observers;

use App\Models\ActivityLog;

class TaskObserver
{
    /**
     * Handle the Task "created" event.
     */
    public function created($task): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'model_type' => 'Task',
            'model_id' => $task->id,
            'changes' => json_encode([
                'title' => $task->title,
                'status' => $task->status,
                'priority' => $task->priority,
            ]),
            'ip_address' => request()->ip(),
        ]);
    }

    /**
     * Handle the Task "updated" event.
     */
    public function updated($task): void
    {
        $changes = $task->getChanges();
        
        if (!empty($changes)) {
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'updated',
                'model_type' => 'Task',
                'model_id' => $task->id,
                'changes' => json_encode([
                    'old' => $task->getOriginal(),
                    'new' => $changes,
                ]),
                'ip_address' => request()->ip(),
            ]);
        }
    }

    /**
     * Handle the Task "deleted" event.
     */
    public function deleted($task): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'model_type' => 'Task',
            'model_id' => $task->id,
            'changes' => json_encode([
                'title' => $task->title,
            ]),
            'ip_address' => request()->ip(),
        ]);
    }
}
