<?php

namespace Webkul\Project\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Analytic\Models\Record;
use Webkul\Security\Traits\HasOwnershipScope;

class Timesheet extends Record
{
    use HasOwnershipScope;

    protected static function ownershipScopeIsGlobal(): bool
    {
        return false;
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($timesheet) {
            $timesheet->updateTaskTimes();
        });

        static::updated(function ($timesheet) {
            $timesheet->updateTaskTimes();
        });

        static::deleted(function ($timesheet) {
            $timesheet->updateTaskTimes();
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Recalculate the times of the task and of every task above it.
     */
    public function updateTaskTimes()
    {
        $task = $this->task;

        $updatedIds = [];

        while ($task && ! in_array($task->id, $updatedIds)) {
            $effectiveHours = $task->timesheets()->sum('unit_amount');
            $subTaskHours = self::whereIn('task_id', $task->descendantIds())->sum('unit_amount');
            $hoursSpent = $effectiveHours + $subTaskHours;

            $task->update([
                'total_hours_spent'       => $hoursSpent,
                'effective_hours'         => $effectiveHours,
                'subtask_effective_hours' => $subTaskHours,
                'overtime'                => $hoursSpent > $task->allocated_hours ? $hoursSpent - $task->allocated_hours : 0,
                'remaining_hours'         => $task->allocated_hours - $hoursSpent,
                'progress'                => $task->allocated_hours ? ($hoursSpent / $task->allocated_hours) * 100 : 0,
            ]);

            $updatedIds[] = $task->id;

            $task = $task->parent;
        }
    }

    public function updateTaskTimesOld()
    {
        if (! $this->task) {
            return;
        }

        $totalTime = $this->task->timesheets()->sum('unit_amount');

        $this->task->update([
            'total_hours_spent' => $totalTime,
            'effective_hours'   => $totalTime,
            'overtime'          => $totalTime > $this->task->allocated_hours ? $totalTime - $this->task->allocated_hours : 0,
            'remaining_hours'   => $this->task->allocated_hours - $totalTime,
            'progress'          => $this->task->allocated_hours ? ($totalTime / $this->task->allocated_hours) * 100 : 0,
        ]);
    }
}
