<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resume extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $keyType = 'string';
    
    public $incrementing = false;

    protected $fillable = [
        'file_name', 
        'file_url',
        'contact_details',
        'summary',
        'education',
        'skills',
        'Experience',
        'user_id',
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
    public function user() {
        return $this->belongsTo(User::class);
    }

    public function jobApplications() {
        return $this->hasMany(JobApplication::class);
    }

}
