<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sala extends Model
{
    use HasFactory;

    protected $table = 'SALA';
    public $timestamps = false;

    protected $fillable = [
        'ID', 
        'Descripcion',
        'Capacidad'     
];

}
