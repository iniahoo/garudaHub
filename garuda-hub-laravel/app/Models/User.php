<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nama', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relasi: satu user dapat memiliki banyak proyek
        public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'client_id');
    }

    // Relasi: satu developer dapat memiliki banyak penawaran
    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'developer_id');
    }
}