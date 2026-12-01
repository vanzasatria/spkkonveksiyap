<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Material;
use App\Models\Order;
use App\Services\AuditService;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['material', 'latestCalculation.recommendation.recommendedSupplier'])
            ->latest()
            ->paginate(10);

        $materials = Material::where('is_active', true)->orderBy('code')->get();
        $nextCode = 'PSN-' . str_pad(Order::count() + 1, 3, '0', STR_PAD_LEFT);

        return view('orders.index', compact('orders', 'materials', 'nextCode'));
    }

    public function create()
    {
        $materials = Material::where('is_active', true)->orderBy('code')->get();
        $nextCode = 'PSN-' . str_pad(Order::count() + 1, 3, '0', STR_PAD_LEFT);

        return view('orders.create', compact('materials', 'nextCode'));
    }

    public function store(OrderRequest $request)
    {
        $order = Order::create(array_merge($request->validated(), [
            'status' => 'menunggu_penilaian',
            'is_simulation' => false,
            'created_by' => Auth::id(),
        ]));

        AuditService::log('create_order', 'Order', $order->id, null, $order->toArray());

        return redirect()->route('orders.ranking', $order)
            ->with('success', "Pesanan {$order->code} berhasil dibuat. Silakan isi penilaian supplier yang cocok.");
    }

    public function update(OrderRequest $request, Order $order)
    {
        $old = $order->toArray();
        $order->update($request->validated());

        AuditService::log('update_order', 'Order', $order->id, $old, $order->toArray());

        return redirect()->route('orders.ranking', $order)
            ->with('success', "Data pesanan {$order->code} berhasil diperbarui.");
    }
}
