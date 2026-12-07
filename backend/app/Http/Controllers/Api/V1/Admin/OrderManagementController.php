<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderManagementController extends Controller
{
    public function __construct(private OrderService $service) {}

    public function index(Request $request)
    {
        $orders = Order::with(['user', 'payment'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->search, fn($q) => $q->where('order_number', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(15);

        return response()->json(['data' => $orders]);
    }

    public function show(Order $order)
    {
        return response()->json(['data' => $order->load(['user', 'items', 'payment', 'statusHistory.changedBy'])]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status'  => 'required|string',
            'comment' => 'nullable|string',
        ]);

        $order = $this->service->updateStatus($order, $data['status'], $data['comment'] ?? null, $request->user()->id);

        return response()->json(['data' => $order]);
    }
}
