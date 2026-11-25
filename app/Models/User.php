<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Atribut pengguna yang dapat diisi bersama melalui model.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'password',
    ];

    /**
     * Sembunyikan kata sandi dan token saat data pengguna diserialisasi.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Atur konversi tipe atribut pengguna.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Seluruh pesanan sewa milik pengguna.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Seluruh ulasan yang ditulis pengguna.
     */
    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }
}
