<?php

namespace App\Models;

use App\Models\User;

use Illuminate\Database\Eloquent\Model;
class JobSeekerProfile extends Model
{
    protected $fillable = [
    'user_id',
    'job_title',
    'summary',
    'date_of_birth',
    'gender',
    'address',
    'profile_photo',
];
public function user()
{
    return $this->belongsTo(User::class);
}
}
