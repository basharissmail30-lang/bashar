<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class catergorie extends Model
{
    protected $table='catergories';
    protected $fillable = [
        'id',
        'name',
        'imagepath'
    ];
}
