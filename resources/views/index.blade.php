@extends('layout')

@section('content')
    <div class="container text-center mt-5">
        <h1 class="display-4">Welcome to Your Sales Dashboard 🚀</h1>
        <p class="lead">Track your products, customers, and invoices with ease.</p>

        <div class="mt-4">
            @guest
                <a href="{{ route('login') }}" class="btn btn-primary mx-2">🔐 Login</a>
                <a href="{{ route('register') }}" class="btn btn-success mx-2">📝 Register</a>
                <a href="{{ route('password.request') }}" class="btn btn-warning mx-2">🔁 Reset Password</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-dark mx-2">📊 Go to Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger mx-2">🚪 Logout</button>
                </form>
            @endguest
        </div>

        <img src="https://source.unsplash.com/featured/?business,analytics" class="img-fluid mt-5 rounded" alt="Dashboard Preview">
    </div>
@endsection
