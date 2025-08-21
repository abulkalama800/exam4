<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InvoiceController extends Controller {
    public function generateInvoice($saleId) { /* create invoice */ }
    public function downloadInvoice($id) { /* PDF download */ }
    public function allInvoices() { /* list all */ }
}

