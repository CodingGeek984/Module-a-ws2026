<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'role',
        'token',
    ];

    protected $hidden = [
        'password',
        'token',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d\TH:i:s.') . '000Z';
    }

    public function adverts()
    {
        return $this->hasMany(Advert::class);
    }
}
