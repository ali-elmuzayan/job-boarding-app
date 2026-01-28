<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobVacancy extends Model
{
    use HasFactory, HasUuids, SoftDeletes; 

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'title', 
        'description', 
        'location', 
        'salary', 
        'type', 
        'company_id', 
        'job_category_id',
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
    public function company(): BelongsTo {
        return $this->belongsTo(Company::class);
    }

    public function jobCategory(): BelongsTo {
        return $this->belongsTo(JobCategory::class);
    }

    public function jobApplications(): HasMany {
        return $this->hasMany(JobApplication::class);
    }
}
