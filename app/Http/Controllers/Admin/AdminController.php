<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //Logout
    public function AdminLogOut()
    {
       // Return the admin dashboard view
       \Illuminate\Support\Facades\Auth::guard('web')->logout();

        session()->invalidate();

        session()->regenerateToken();

        return redirect('/login');
    }
}
