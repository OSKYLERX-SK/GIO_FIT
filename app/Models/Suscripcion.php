<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suscripcion extends Model
{
    use HasFactory;

    protected $table = 'SUSCRIPCION';
    public $timestamps = false;
    protected $primaryKey = 'ID';

    protected $fillable = [
        'Membresia',
        'Plan',
        'Descripcion',
        'Precio',
    ];

}
