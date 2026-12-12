<?php

namespace App\Models;

use App\Notifications\EnlaceContrasena;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// El estado no va en fillable: lo pone el servidor, nunca llega de un formulario.
#[Fillable(['name', 'username', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function estaActivo(): bool
    {
        return $this->estado === 'activo';
    }

    // El correo del enlace va en español
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new EnlaceContrasena($token));
    }
}
