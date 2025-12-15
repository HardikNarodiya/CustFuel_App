<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        //this is for check if User has session and login
        $AuthCheck = !Auth::check();
        if ($AuthCheck === false) {
            Session::flush();
            auth()->guard()->logout();
            return redirect()->route('login');
        }
        //this logic is a session Expired Time Check And Redirect Login Page
        $User = Session::get('User');
        if ($User === null) {
            session()->flash('error', 'Please login to access this page.');
            return redirect()->route('login');
        }
        //if everythig is perfect then redirect to home page
        return view('home');
    }
}
