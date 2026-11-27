<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'hourly_rate'];

    public function devices()
    {
        return $this->hasMany(Device::class);
    }
}
