<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpinRecord extends Model
{
    protected $fillable = [
        'user_id',
        'spin_cost',
        'reward',
        'result',
    ];
}
