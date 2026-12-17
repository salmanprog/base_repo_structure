<?php

namespace App\Http\Controllers\Admin\Order;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));

        $transactions = Transaction::query()
            ->with('order')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('transaction_number', 'like', "%{$search}%")
                        ->orWhere('payment_method', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhere('gateway_reference', 'like', "%{$search}%")
                        ->orWhereHas('order', function ($oq) use ($search) {
                            $oq->where('order_number', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('screens.admin.orders.transactions.index', [
            'transactions' => $transactions,
            'search' => $search,
            'pageTitle' => 'Transactions',
            'breadcrumbs' => ['Order Management', 'Transaction'],
        ]);
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load('order.items');

        return view('screens.admin.orders.transactions.show', [
            'transaction' => $transaction,
            'pageTitle' => 'Transaction '.$transaction->transaction_number,
            'breadcrumbs' => ['Order Management', 'Transaction', 'Details'],
        ]);
    }
}
