<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorSession extends Model
{
    /** @use HasFactory<\Database\Factories\VisitorSessionFactory> */
    use HasFactory;

    protected $fillable = [
        'visitor_hash',
        'visited_date',
        'last_seen_at',
    ];

    protected function casts(): array
    {
        return [
            'visited_date' => 'date',
            'last_seen_at' => 'datetime',
        ];
    }
}
