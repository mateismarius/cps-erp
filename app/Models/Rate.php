<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'rateable_type',
        'rateable_id',
        'worker_id',
        'rate_type',
        'rate_amount',
        'currency',
        'valid_from',
        'valid_until',
        'is_active',
    ];

    protected $casts = [
        'rate_amount' => 'decimal:2',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'is_active' => 'boolean',
    ];

    public function rateable()
    {
        return $this->morphTo();
    }

    public function worker()
    {
        return $this->belongsTo(Worker::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', now());
            });
    }
}
