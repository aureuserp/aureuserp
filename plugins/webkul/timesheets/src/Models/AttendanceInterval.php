<?php

namespace Webkul\Timesheet\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Employee\Models\Employee;
use Webkul\Support\Traits\BelongsToCompany;

class AttendanceInterval extends Model
{
    use BelongsToCompany;

    protected $table = 'timesheet_attendances';

    protected function casts(): array
    {
        return ['revisions'=>'array', 'hourly_rate'=>'decimal:4'];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function seconds(): ?int
    {
        if (! $this->effective_end) {
            return null;
        }

        return strtotime($this->effective_end.' UTC') - strtotime($this->effective_start.' UTC');
    }
}
