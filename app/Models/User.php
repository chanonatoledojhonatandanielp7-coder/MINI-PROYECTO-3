<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Ticket;
use App\Models\SaleDetail;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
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

    public function verificationCode(): HasOne
    {
        return $this->hasOne(VerificationCode::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'administrador';
    }

    public function isManager(): bool
    {
        return $this->role === 'gerente';
    }

    public function isClient(): bool
    {
        return $this->role === 'cliente';
    }

/**
 * Productos publicados por el usuario.
 */
public function products(): HasMany
{
    return $this->hasMany(Product::class, 'seller_id');
}

/**
 * Compras realizadas por el usuario.
 */
public function purchases(): HasMany
{
    return $this->hasMany(Sale::class, 'buyer_id');
}

/**
 * Ventas realizadas por el usuario como vendedor.
 */
public function salesAsSeller(): HasMany
{
    return $this->hasMany(Sale::class, 'seller_id');
}

/**
 * Tickets pertenecientes al usuario.
 */
public function tickets(): HasMany
{
    return $this->hasMany(Ticket::class, 'user_id');

}

/**
 * Detalles de los productos comprados.
 * Relación hasManyThrough.
 */
public function purchasedDetails(): HasManyThrough
{
    return $this->hasManyThrough(
        SaleDetail::class,
        Sale::class,
        'buyer_id',
        'sale_id',
        'id',
        'id'
    );
}

}