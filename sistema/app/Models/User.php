<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function projects()
    {
        return $this->hasMany(\App\Models\Project::class);
    }

    public function agents()
    {
        return $this->hasMany(\App\Models\Agent::class);
    }

    public function tasks()
    {
        return $this->hasMany(\App\Models\Task::class);
    }

    // ---- Perfis do sistema da associação ----

    public function ehAdministrador(): bool
    {
        return $this->perfil === 'administrador';
    }

    public function ehFinanceiro(): bool
    {
        return $this->perfil === 'financeiro';
    }

    // Usuário sem perfil (ex.: só do CIDP) não acessa a associação.
    public function temAcessoAssociacao(): bool
    {
        return in_array($this->perfil, ['administrador', 'financeiro'], true);
    }
}