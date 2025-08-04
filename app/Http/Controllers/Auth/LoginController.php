<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller // ← HARUS extend Controller!
{
    use AuthenticatesUsers;

    /**
     * Redirect path after login
     */
    protected $redirectTo = '/tasks';

    /**
     * Constructor
     */
    
}
