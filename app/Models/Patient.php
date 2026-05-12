<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model; // <-- Importamos el modelo de MongoDB

class Patient extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'patients'; // Nombre de la colección

    protected $fillable = [
        'document',
        'name',
        'birthDate',
        'gender',
        'contact',
        'clinicalData'
    ];
}