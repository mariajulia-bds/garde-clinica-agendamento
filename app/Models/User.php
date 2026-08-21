<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Campos que podem ser preenchidos no cadastro ou atualização do usuário.
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // Campos que não devem aparecer quando os dados do usuário forem retornados.
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Define o formato de alguns campos do usuário.
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}