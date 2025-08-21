<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller {
    public function register(Request $request) { /* validate & create user */ }
    public function login(Request $request) { /* issue JWT token */ }
    public function logout() { /* invalidate token */ }
    public function resetPassword(Request $request) { /* send reset link */ }
    public function updateProfile(Request $request) { /* update user info */ }
}

