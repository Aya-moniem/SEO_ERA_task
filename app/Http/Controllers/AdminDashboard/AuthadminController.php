<?php

namespace App\Http\Controllers\AdminDashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class AuthadminController extends Controller
{
   
    
    public function showLoginForm(){
        return view('Auth.login');
    }

    public function login(Request $request)
    {
        
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            if (auth()->user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            Auth::logout(); 
        }

        return back()->withErrors(['email' => 'Invalid credentials or not admin']);
    }

  
 

    public function logout()
    {
        Auth::logout();
        return redirect()->route("login");
    }
}
