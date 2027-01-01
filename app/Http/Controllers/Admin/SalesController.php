<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class SalesController extends Controller
{
    //
    
    public function index()
    {
        $monthlySales = Order::query()
            ->selectRaw("
                DATE_FORMAT(created_at, '%Y-%m') as month,
                DATE_FORMAT(created_at, '%b %Y') as month_name,
                SUM(total) as total_sales
            ")
            ->where('status', 'delivered')
            ->groupBy('month', 'month_name')
            ->orderBy('month', 'DESC')
            ->get();

        return view('admin.sales.index', compact('monthlySales'));
    }


}
