<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SprintTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'sprint_id',
        'task_id',
        'user_id',
        'hours',
        'is_herdado',
        'is_extra',
    ];

    protected function casts(): array
    {
        return [
            'is_herdado' => 'boolean',
            'is_extra' => 'boolean',
        ];
    }

    public function sprint(): BelongsTo
    {
        return $this->belongsTo(Sprint::class);
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
