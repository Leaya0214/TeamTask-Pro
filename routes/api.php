<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\AttachmentController;
use App\Http\Controllers\Api\SubtaskController;
use App\Http\Controllers\Api\LabelController;
use App\Http\Controllers\Api\TaskChecklistController;
use App\Http\Controllers\Api\WorkspaceController;
use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\TaskSearchController;
use App\Http\Controllers\Api\BulkTaskController;
use App\Http\Controllers\Api\TimeTrackingController;

// Public authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected API routes - require authentication and tenant context
Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
    
    // User info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Authentication (protected routes)
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);

    // Workspaces
    Route::apiResource('workspaces', WorkspaceController::class);

    // Teams
    Route::apiResource('teams', TeamController::class);
    Route::post('/teams/{team}/members', [TeamController::class, 'addMember']);
    Route::delete('/teams/{team}/members/{userId}', [TeamController::class, 'removeMember']);

    // Projects
    Route::apiResource('projects', ProjectController::class);

    // Tasks
    Route::apiResource('tasks', TaskController::class);

    // Subtasks
    Route::get('/tasks/{task}/subtasks', [SubtaskController::class, 'index']);
    Route::post('/tasks/{task}/subtasks', [SubtaskController::class, 'store']);
    Route::get('/subtasks/{subtask}', [SubtaskController::class, 'show']);
    Route::put('/subtasks/{subtask}', [SubtaskController::class, 'update']);
    Route::delete('/subtasks/{subtask}', [SubtaskController::class, 'destroy']);
    Route::post('/subtasks/{subtask}/toggle', [SubtaskController::class, 'toggle']);

    // Task Checklists
    Route::get('/tasks/{task}/checklists', [TaskChecklistController::class, 'index']);
    Route::post('/tasks/{task}/checklists', [TaskChecklistController::class, 'store']);
    Route::put('/checklists/{checklist}', [TaskChecklistController::class, 'update']);
    Route::delete('/checklists/{checklist}', [TaskChecklistController::class, 'destroy']);
    Route::post('/checklists/{checklist}/toggle', [TaskChecklistController::class, 'toggle']);

    // Comments
    Route::apiResource('comments', CommentController::class);

    // Attachments
    Route::apiResource('attachments', AttachmentController::class);
    Route::get('/attachments/{attachment}/download', [AttachmentController::class, 'download']);

    // Labels
    Route::apiResource('labels', LabelController::class);
    Route::post('/labels/{label}/attach', [LabelController::class, 'attachToTask']);
    Route::delete('/labels/{label}/tasks/{task}', [LabelController::class, 'detachFromTask']);

    // Activity Logs
    Route::get('/activity-logs', [ActivityLogController::class, 'index']);
    Route::get('/activity-logs/{modelType}/{modelId}', [ActivityLogController::class, 'forModel']);

    // Task Search & Filtering
    Route::get('/tasks/search', [TaskSearchController::class, 'search']);
    Route::get('/tasks/overdue', [TaskSearchController::class, 'overdue']);
    Route::get('/tasks/my-tasks', [TaskSearchController::class, 'myTasks']);
    Route::get('/tasks/created-by-me', [TaskSearchController::class, 'createdByMe']);

    // Bulk Operations
    Route::post('/tasks/bulk-update', [BulkTaskController::class, 'bulkUpdate']);
    Route::post('/tasks/bulk-delete', [BulkTaskController::class, 'bulkDelete']);
    Route::post('/tasks/bulk-assign', [BulkTaskController::class, 'bulkAssign']);
    Route::post('/tasks/bulk-add-labels', [BulkTaskController::class, 'bulkAddLabels']);

    // Time Tracking
    Route::apiResource('time-tracking', TimeTrackingController::class);
    Route::get('/tasks/{task}/time-summary', [TimeTrackingController::class, 'taskSummary']);
});
