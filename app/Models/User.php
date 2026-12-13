<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // مهم
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model: User
 * يستخدم لتسجيل دخول المدير فقط
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable; // مهم

    // use Notifiable;

    /**
     * الأعمدة المسموح حفظها (Mass Assignment)
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function addresses()
    {
        return $this->hasMany(Address::class)->orderByDesc('is_default')->orderByDesc('id');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoriteProducts()
    {
        return $this->belongsToMany(Product::class, 'favorites')->withTimestamps();
    }

    /**
     * الأعمدة المخفية عند الإرجاع
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
}
