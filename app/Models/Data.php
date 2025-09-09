<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Data extends Model
{
    protected $table = 'user';

    protected $fillable = ['username','email','password'];

    public $timestamps = false;
}
