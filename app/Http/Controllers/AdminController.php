<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
     public function index()
    {
        return view('Admin.index'); // resources/views/admin/index.blade.php
    }

    public function adminLogin()
    {
        return view('Admin.login');
    }

}
