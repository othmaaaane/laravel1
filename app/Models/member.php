<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class member extends Model
{
    protected $fillable=[
        'nom',
        'prenom',
        'email',
        'password',
        'isAdmin'
    ];
}
