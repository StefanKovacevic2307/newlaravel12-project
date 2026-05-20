<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentDocument extends Model
{
    protected $fillable = [
        'shipment_id',
        'user_id',
        'file_name',
        'file_path',
        'file_type',
        'mime_type',
        'file_size',
    ];


    public function shipment()
    {
        return $this->belongsTo(Shipments::class);
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
