<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function index()
    {
        return response()->json([
            'total_orders'   => Order::count(),
            'total_users'    => User::count(),
            'total_payments' => Payment::count(),
            'total_revenue'  => Payment::sum(DB::raw('price * (1 - discount / 100) * quantity')),
        ]);
    }

    public function monthlyRevenue()
    {
        $data = Payment::select(
            DB::raw("DATE_FORMAT(created_at, '%b %Y') as month"),
            DB::raw("SUM(price * (1 - discount / 100) * quantity) as revenue")
        )
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"), DB::raw("DATE_FORMAT(created_at, '%b %Y')"))
            ->orderBy(DB::raw("MIN(created_at)"))
            ->get();

        return response()->json([
            'dates'   => $data->pluck('month'),
            'revenue' => $data->pluck('revenue'),
        ]);
    }
}
