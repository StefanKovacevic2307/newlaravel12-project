<?php

namespace App\Observers;

use App\Models\Shipments;
use Illuminate\Support\Facades\Cache;

class ShipmentObserver
{
    public function created(Shipments $shipment): void
    {
        if ($shipment->status === Shipments::STATUS_PENDING) {
            Cache::forget('unassigned_shipments');
        }
    }

    public function updated(Shipments $shipment): void
    {
        Cache::forget('unassigned_shipments');
    }

    public function deleted(Shipments $shipment): void
    {
        Cache::forget('unassigned_shipments');
    }
}
