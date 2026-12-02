<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = [
        'company',
        'industry',
        'tagline',
        'contact_name',
        'email',
        'amount',
    ];
}
