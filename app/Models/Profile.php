<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id','full_name','birthday','contact','address','avatar_path','weight','height','allergies','conditions','hydration_goal','emergency_contacts'
    ];

    protected $casts = [
        'emergency_contacts' => 'array',
        'birthday' => 'date'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
