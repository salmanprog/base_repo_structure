<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $ordersTotal = Order::query()->count();
        $ordersPending = Order::query()->where('status', Order::STATUS_PENDING)->count();
        $productsActive = Product::query()->where('is_active', true)->count();
        $productsTotal = Product::query()->count();
        $usersTotal = User::query()
            ->where('role', config('roles.user'))
            ->count();

        $revenue = (float) Transaction::query()
            ->whereIn('status', [Transaction::STATUS_PAID])
            ->sum('amount');

        $revenueThisMonth = (float) Transaction::query()
            ->whereIn('status', [Transaction::STATUS_PAID])
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('amount');

        $ordersChart = $this->dailyCounts(Order::query(), 7);
        $revenueChart = $this->dailySums(
            Transaction::query()->where('status', Transaction::STATUS_PAID),
            7
        );

        $orderStatusRaw = Order::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $orderStatusLabels = [];
        $orderStatusValues = [];
        foreach (Order::statuses() as $status) {
            $count = (int) ($orderStatusRaw[$status] ?? 0);
            if ($count === 0) {
                continue;
            }
            $orderStatusLabels[] = ucfirst($status);
            $orderStatusValues[] = $count;
        }

        $recentOrders = Order::query()
            ->latest('id')
            ->limit(8)
            ->get(['id', 'order_number', 'name', 'email', 'subtotal', 'status', 'payment_status', 'created_at']);

        return view('screens.admin.dashboard.index', [
            'pageTitle' => 'Dashboard',
            'breadcrumbs' => ['Admin', 'Dashboard'],
            'stats' => [
                'orders' => $ordersTotal,
                'orders_pending' => $ordersPending,
                'products' => $productsActive,
                'products_total' => $productsTotal,
                'users' => $usersTotal,
                'revenue' => $revenue,
                'revenue_month' => $revenueThisMonth,
            ],
            'charts' => [
                'orders' => $ordersChart,
                'revenue' => $revenueChart,
                'order_status' => [
                    'labels' => $orderStatusLabels,
                    'values' => $orderStatusValues,
                ],
            ],
            'recentOrders' => $recentOrders,
        ]);
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<\Illuminate\Database\Eloquent\Model>  $query
     * @return array{labels: list<string>, values: list<int>}
     */
    private function dailyCounts($query, int $days): array
    {
        $start = now()->subDays($days - 1)->startOfDay();
        $rows = (clone $query)
            ->where('created_at', '>=', $start)
            ->select(DB::raw('DATE(created_at) as day'), DB::raw('COUNT(*) as total'))
            ->groupBy('day')
            ->pluck('total', 'day');

        return $this->fillDailySeries($rows, $days, false);
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder<\Illuminate\Database\Eloquent\Model>  $query
     * @return array{labels: list<string>, values: list<float>}
     */
    private function dailySums($query, int $days): array
    {
        $start = now()->subDays($days - 1)->startOfDay();
        $rows = (clone $query)
            ->where('created_at', '>=', $start)
            ->select(DB::raw('DATE(created_at) as day'), DB::raw('SUM(amount) as total'))
            ->groupBy('day')
            ->pluck('total', 'day');

        return $this->fillDailySeries($rows, $days, true);
    }

    /**
     * @param  \Illuminate\Support\Collection<string, mixed>  $rows
     * @return array{labels: list<string>, values: list<int|float>}
     */
    private function fillDailySeries($rows, int $days, bool $asFloat): array
    {
        $labels = [];
        $values = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $day = now()->subDays($i)->startOfDay();
            $key = $day->toDateString();
            $labels[] = $day->format('D');
            $raw = $rows[$key] ?? 0;
            $values[] = $asFloat ? round((float) $raw, 2) : (int) $raw;
        }

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
}
