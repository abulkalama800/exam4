@extends('layout')

@section('content')
    <div class="container">
        <h2 class="my-4">📊 Dashboard</h2>

        <div class="row">
            <!-- Today's Sales -->
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-header">Today’s Sales</div>
                    <div class="card-body">
                        <h5 class="card-title">SAR {{ $todaySales }}</h5>
                    </div>
                </div>
            </div>

            <!-- This Month's Sales -->
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-header">This Month’s Sales</div>
                    <div class="card-body">
                        <h5 class="card-title">SAR {{ $monthSales }}</h5>
                    </div>
                </div>
            </div>

            <!-- Total Sales -->
            <div class="col-md-4">
                <div class="card text-white bg-dark mb-3">
                    <div class="card-header">Total Sales</div>
                    <div class="card-body">
                        <h5 class="card-title">SAR {{ $totalSales }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="row mt-4">
            <div class="col-md-3">
                <a href="/products" class="btn btn-outline-primary w-100">🛒 Products</a>
            </div>
            <div class="col-md-3">
                <a href="/customers" class="btn btn-outline-success w-100">👥 Customers</a>
            </div>
            <div class="col-md-3">
                <a href="/sales" class="btn btn-outline-warning w-100">📈 Sales</a>
            </div>
            <div class="col-md-3">
                <a href="/invoices" class="btn btn-outline-dark w-100">🧾 Invoices</a>
            </div>
        </div>
    </div>
@endsection
