<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use MongoDB\Laravel\Eloquent\Model;

class User extends Model implements AuthenticatableContract
{
    use Authenticatable;

    protected $connection = 'mongodb';
    protected $collection = 'users';

    protected $fillable = [
        'username',
        'password', // Ojo, Laravel espera que la columna se llame 'password' para el login nativo
        'profile',
        'role',
        'specialty',
        'status',
        'security',
        'name', 
        'email',
        'role'
    ];

    protected $hidden = [
        'password',
    ];
}