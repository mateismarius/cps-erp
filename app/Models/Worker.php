<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Worker extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_id',
        'subcontractor_id',
        'worker_type',
        'first_name',
        'last_name',
        'email',
        'phone',
        'trades',
        'status',
    ];

    protected $casts = [
        'trades' => 'array',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function subcontractor()
    {
        return $this->belongsTo(Subcontractor::class);
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_workers')
            ->withPivot('role', 'assigned_date', 'removed_date')
            ->withTimestamps();
    }

    public function timesheets()
    {
        return $this->hasMany(Timesheet::class);
    }

    public function rates()
    {
        return $this->hasMany(Rate::class);
    }

    public function certifications()
    {
        return $this->morphMany(Certification::class, 'certifiable');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
