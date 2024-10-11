<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membresia_Plan extends Model
{
    use HasFactory;

    protected $table = 'MEMBRESIA_PLAN';
    public $timestamps = false;

    protected $fillable = [
        'ID' ,
        'MemID',
        'PlanID',
        'PromID',
        'Precio',
    ];


}
