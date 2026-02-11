<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens; // Asegúrate de tener Passport o el driver de JWT instalado

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // IMPORTANTE: Definir la tabla y la llave primaria correcta
    protected $table = 'efeso.usuario';
    protected $primaryKey = 'id_persona';
    public $incrementing = false; // Como es id_persona de otra tabla, suele no ser autoincremental aquí

    protected $fillable = [
        'id_persona',
        'correo',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}