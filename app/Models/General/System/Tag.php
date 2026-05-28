<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'order_column',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'slug' => 'array',
        ];
    }
}
