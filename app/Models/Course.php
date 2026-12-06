<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'fee',
        'duration',
    ];

    protected function casts(): array
    {
        return [
            'fee' => 'decimal:2',
        ];
    }
}

