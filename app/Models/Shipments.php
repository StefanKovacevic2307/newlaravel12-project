<?php

namespace App\Models;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;


class Shipments extends Model
{
     const STATUS_PENDING = 'pending';
    const STATUS_IN_PROGRESS = 'start';
    const STATUS_COMPLETED = 'completed';
    const ALLOWED_STATUSES = [
    self::STATUS_PENDING,
    self::STATUS_IN_PROGRESS,
    self::STATUS_COMPLETED,
];
    protected $fillable = [
        'title', 'from_city', 'from_country',
        'to_city', 'to_country', 'price', 'status',
        'user_id', 'details', 'client_id',
    ];
    public function setStatusAttribute($status)
{
    if (!in_array($status, self::ALLOWED_STATUSES)) {
        throw new \Exception("Invalid status");
    }

    $this->attributes['status'] = $status;
}
protected static function booted()
{
    static::created(function ($shipment) {
        if ($shipment->status === self::STATUS_PENDING) {
            Cache::forget('unassigned_shipments');
        }
    });

    static::updated(function ($shipment) {
        Cache::forget('unassigned_shipments');
    });

    static::deleted(function ($shipment) {
        Cache::forget('unassigned_shipments');
    });
}
public function documents()
{
    return $this->hasMany(ShipmentDocument::class);
}

public function scopeUnassingedShipments($query)
{
    return $query->where('status',self::STATUS_PENDING);
}
}
