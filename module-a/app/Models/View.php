<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;

class View extends Model
{
    protected $table = 'views';
    protected $primaryKey = null;
    public $incrementing = false;

    protected $fillable = [
        'advert_id',
        'user_id',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d\TH:i:s.') . '000Z';
    }

    public function advert()
    {
        return $this->belongsTo(Advert::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
