<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'image',
        'clients_id',
        'vendeurs_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the role associated with the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Get the vendeur associated with the user.
     */
    public function client()
    {
        return $this->belongsTo(Client::class, 'clients_id');
    }

    // public function vendeur()
    // {
    //     return $this->belongsTo(Vendeur::class, 'vendeurs_id');
    // }
    public function vendeur()
    {
        return $this->belongsTo(Vendeur::class, 'vendeurs_id');
    }

    /**
     * Get the category associated with the user.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'categorie_id');
    }
}
