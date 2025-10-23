<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function dashboard(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        $users = [
            'Keisya' => '3006',
            'Admin' => '1234'
        ];

        if (isset($users[$username]) && $users[$username] === $password) {
            session(['username' => $username]);

            return redirect()->route('dashboard.show');
        } else {
            return back()->with('error', 'Invalid username or password.');
        }
    }

    public function showDashboard()
    {
        $username = session('username');
        return view('dashboard', compact('username'));
    }

    public function pengelolaan()
    {
        $username = session('username');
        return view('pengelolaan', compact('username'));
    }

    public function profile()
    {
        $username = session('username');
        return view('profile', compact('username'));
    }

    public function logout(Request $request)
    {
        $request->session()->flush(); 
        return redirect()->route('login')->with('message', 'You have been logged out successfully.');
    }
}
