<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Record extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'medication_id', 'taken', 'details', 'name'];

    // User relationship
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Medication relationship
    public function medication()
    {
        return $this->belongsTo(Medication::class);
    }
}
