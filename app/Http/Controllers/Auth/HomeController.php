<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
<<<<<<< HEAD:app/Http/Controllers/HomeController.php
use app\Http\Controllers\Controller;
=======
use App\Http\Controllers\Controller;
>>>>>>> f0211bd3bd2972a7835f57b8cf10cfd96cfffe0d:app/Http/Controllers/Auth/HomeController.php

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
}
