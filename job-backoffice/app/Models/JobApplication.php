<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobApplication extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    public const array STATUS = ['pending', 'accepted', 'rejected'];

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
    'status',
    'ad_generated_score',
    'ad_generated_feedback',
    'user_id',
    'resume_id',
    'job_vacancy_id',
    ];

    protected $dates = [
        'deleted_at',
    ];

    protected function casts(): array {
        return [
            'deleted_at' => 'datetime',
        ];
    }


    /**********  Relationships  ************/
    public function user():BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function resume():BelongsTo {
        return $this->belongsTo(Resume::class);
    }

    public function jobVacancy(): BelongsTo {
        return $this->belongsTo(JobVacancy::class);
    }
    
}
