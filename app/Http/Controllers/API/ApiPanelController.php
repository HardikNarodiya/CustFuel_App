<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApiPanelController extends Controller
{
    public function showloginpage()
    {
        return view('auth.apipanel_login');
    }

    public function loginapidata(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        if ($email === 'karanapi@gmail.com' && $password === 'karanapi') {
            // Login successful
            session(['user' => $email]);
            return redirect()->route('dashboard');
        } else {
            // Login failed
            return redirect()->route('login.show')->with('error', 'Invalid credentials.');
        }
    }

    public function dashboard()
    {
        if (session('user')) {
            return view('auth.apipanel_dashboard');
        } else {
            return redirect()->route('login.show');
        }
    }

    public function logoutapidata()
    {
        session()->forget('user');
        // session()->flush(); // or session()->forget('your_session_key') if specific
        return redirect()->route('login.show')->with('success', 'Logged out successfully.');
    }
}
