<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medication extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'name',
    'dose',        // ✅ correct
    'frequency',
    'time',
    'schedule',
    'start_date',
    'end_date',
    'taken',
    ];

    // Automatically cast these fields to Carbon instances
    protected $casts = [
        'start_date',
        'end_date',
        'schedule',
    ];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
