<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Appointment extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'appointments';

    protected $fillable = [
        'patientId',
        'patientName',
        'doctorId',
        'doctorName',
        'specialty',
        'schedule',
        'reason',
        'status'
    ];
}