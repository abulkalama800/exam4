<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SaleController extends Controller {
    public function createSale(Request $request) { /* process sale */ }
    public function printReceipt($id) { /* generate PDF */ }
    public function history() { /* sales report */ }
}

