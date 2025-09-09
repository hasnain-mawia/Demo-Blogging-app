<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Redirect;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

<<<<<<< HEAD
    public const RERIRECTTO = 'dashboard'; 
=======
    public const REDIRECTTO = 'dashboard';

>>>>>>> f0211bd3bd2972a7835f57b8cf10cfd96cfffe0d
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
<<<<<<< HEAD
    protected $redirectTo = LoginController::RERIRECTTO;
=======
    protected $redirectTo = LoginController::REDIRECTTO;
>>>>>>> f0211bd3bd2972a7835f57b8cf10cfd96cfffe0d

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
