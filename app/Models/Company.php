<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'name',
        'address',
        'industry',
        'website',
        'owner_id',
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
    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
