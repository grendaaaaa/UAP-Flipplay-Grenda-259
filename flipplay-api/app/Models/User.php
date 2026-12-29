<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

#[Fillable(['name', 'email', 'role', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    // Relasi Many-to-Many: User memiliki banyak media di koleksinya
    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'media_user')
            ->withPivot('status', 'notes', 'personal_rating')
            ->withTimestamps();
    }

    // Identifier yang disimpan di klaim subject JWT
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    // Custom claims tambahan untuk JWT (menyertakan role user)
    public function getJWTCustomClaims(): array
    {
        return [
            'role' => $this->role,
        ];
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
