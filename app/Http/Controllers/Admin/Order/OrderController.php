<?php

namespace App\Http\Controllers\Admin\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));

        $orders = Order::query()
            ->withCount('items')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhere('payment_status', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('screens.admin.orders.orders.index', [
            'orders' => $orders,
            'search' => $search,
            'pageTitle' => 'Orders',
            'breadcrumbs' => ['Order Management', 'Order'],
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'transactions', 'user']);

        return view('screens.admin.orders.orders.show', [
            'order' => $order,
            'pageTitle' => 'Order '.$order->order_number,
            'breadcrumbs' => ['Order Management', 'Order', 'Details'],
        ]);
    }
}
