<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rutina extends Model
{
    use HasFactory;

    protected $table = 'RUTINA';
    public $timestamps = false;
    protected $primaryKey = 'ID';

    protected $fillable = [
        'Nombre', 
        'Descripcion', 
    ];

}
