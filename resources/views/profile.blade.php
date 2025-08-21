@extends('layout')

@section('content')
    <h2>Update Profile</h2>
    <form method="POST" action="/api/profile-update">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $user->name }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $user->email }}">
        </div>
        <button type="submit" class="btn btn-info">Update</button>
    </form>
@endsection
