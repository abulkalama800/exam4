@extends('layout')

@section('content')
    <h2>Reset Password</h2>
    <form method="POST" action="/api/password-reset">
        @csrf
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-warning">Send Reset Link</button>
    </form>
@endsection
