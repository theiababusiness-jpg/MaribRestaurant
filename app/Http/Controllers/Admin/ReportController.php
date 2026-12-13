<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$start, $end] = $this->range($request);

        $base = Order::query()->whereBetween('created_at', [$start, $end]);
        $revenueBase = (clone $base)->whereNotIn('status', ['cancelled', 'failed_payment']);

        $revenue = (float) (clone $revenueBase)->sum('total');
        $ordersCount = (clone $base)->count();
        $paidCount = (clone $revenueBase)->count();
        $avgOrder = $paidCount > 0 ? round($revenue / $paidCount, 2) : 0;
        $itemsSold = (int) DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween('orders.created_at', [$start, $end])
            ->whereNotIn('orders.status', ['cancelled', 'failed_payment'])
            ->sum('order_items.qty');

        $daily = (clone $base)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as orders_count, COALESCE(SUM(CASE WHEN status NOT IN (\'cancelled\', \'failed_payment\') THEN total ELSE 0 END), 0) as revenue')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $branchStats = Order::query()
            ->whereBetween('orders.created_at', [$start, $end])
            ->whereNotIn('orders.status', ['cancelled', 'failed_payment'])
            ->leftJoin('branches', 'branches.id', '=', 'orders.branch_id')
            ->selectRaw('COALESCE(branches.name, orders.branch_id) as label, COUNT(*) as orders_count, COALESCE(SUM(orders.total),0) as revenue')
            ->groupBy('label')
            ->orderByDesc('revenue')
            ->get();

        $paymentStats = (clone $base)
            ->selectRaw('COALESCE(payment_provider, payment_method, \'cash\') as label, COUNT(*) as orders_count, COALESCE(SUM(CASE WHEN status NOT IN (\'cancelled\', \'failed_payment\') THEN total ELSE 0 END),0) as revenue')
            ->groupBy('label')
            ->orderByDesc('revenue')
            ->get();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween('orders.created_at', [$start, $end])
            ->whereNotIn('orders.status', ['cancelled', 'failed_payment'])
            ->selectRaw('order_items.product_name as name, COALESCE(SUM(order_items.qty),0) as qty, COALESCE(SUM(order_items.line_total),0) as revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty')
            ->limit(10)
            ->get();

        return view('admin.reports.index', compact(
            'start', 'end', 'revenue', 'ordersCount', 'paidCount', 'avgOrder', 'itemsSold',
            'daily', 'branchStats', 'paymentStats', 'topProducts'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        [$start, $end] = $this->range($request);

        $orders = Order::query()
            ->with(['items', 'branch'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at')
            ->get();

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['code', 'date', 'customer', 'phone', 'branch', 'fulfillment', 'payment', 'provider', 'status', 'subtotal', 'delivery_fee', 'discount', 'total']);

            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->code,
                    optional($order->created_at)->format('Y-m-d H:i'),
                    $order->customer_name,
                    $order->customer_phone,
                    $order->branch?->name,
                    $order->fulfillment_method,
                    $order->payment_method,
                    $order->payment_provider,
                    $order->status,
                    $order->items_subtotal,
                    $order->delivery_fee,
                    $order->discount_amount,
                    $order->total,
                ]);
            }

            fclose($out);
        }, 'orders-'.$start->format('Ymd').'-'.$end->format('Ymd').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function range(Request $request): array
    {
        $start = $request->filled('start') ? \Illuminate\Support\Carbon::parse($request->input('start'))->startOfDay() : now()->subDays(29)->startOfDay();
        $end = $request->filled('end') ? \Illuminate\Support\Carbon::parse($request->input('end'))->endOfDay() : now()->endOfDay();

        if ($start->gt($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->endOfDay()];
        }

        return [$start, $end];
    }
}
