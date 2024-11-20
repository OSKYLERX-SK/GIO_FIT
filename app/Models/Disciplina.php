<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disciplina extends Model
{
    use HasFactory;

    protected $table = 'DISCIPLINA';
    public $timestamps = false;
    protected $primaryKey = 'ID';

    protected $fillable = [
        'Nombre',
        'Grupo',
        'Cupo',
        'SalaID',
    ];
}
