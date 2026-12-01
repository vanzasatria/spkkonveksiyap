<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SupplierMaterial;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class SupplierMatchService
{
    /**
     * Match verified/active suppliers that fulfill the order's material, stock, and deadline requirements.
     */
    public function matchSuppliersForOrder(Order $order): Collection
    {
        $daysUntilDeadline = max(1, Carbon::today()->diffInDays($order->deadline, false));

        return SupplierMaterial::with(['supplier', 'material'])
            ->where('material_id', $order->material_id)
            ->where('is_active', true)
            ->where('stock_capacity', '>=', $order->quantity)
            ->where('lead_time_days', '<=', $daysUntilDeadline)
            ->whereHas('supplier', function ($q) {
                $q->whereIn('status', ['aktual', 'kandidat'])
                  ->where('verification_status', 'terverifikasi');
            })
            ->get();
    }
}
