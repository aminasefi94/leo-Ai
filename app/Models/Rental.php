<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = ['device_id', 'customer', 'hourly_rate', 'started_at', 'ended_at', 'total'];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /** Cost for the elapsed time (billed per started minute). */
    public function costUntil(\DateTimeInterface $end): int
    {
        $seconds = max(0, $end->getTimestamp() - $this->started_at->getTimestamp());
        $minutes = max(1, (int) ceil($seconds / 60));
        return (int) round($minutes / 60 * $this->hourly_rate);
    }
}
