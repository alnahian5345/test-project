<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = "Users";
    protected $primaryKey = "id";
    public $timestamps = false;

    protected $fillable = [
        'name',
        'date_of_birth',
        'gmail',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
