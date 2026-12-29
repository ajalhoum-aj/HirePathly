<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
class Employer extends Model
{
    protected $fillable = [
    'user_id',
    'position',
];

public function user()
{return $this->belongsTo(User::class);
}
}
