<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller {
    public function stats() {
        return [
            'today_sales' => Sale::today()->sum('total'),
            'month_sales' => Sale::thisMonth()->sum('total'),
            'total_sales' => Sale::sum('total'),
        ];
    }
}

