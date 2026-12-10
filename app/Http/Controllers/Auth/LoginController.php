<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\User;

class LoginController extends Controller
{
    // Alias the trait login method so you can call it inside your override
	use AuthenticatesUsers;

    protected $redirectTo = 'user/home';

    public function __construct()
    {
    $this->middleware('guest')->except('logout');
    $this->middleware('auth')->only('logout');
    }

    protected function authenticated($request, $user)
    {

        if ($user->hasRole('admin')) {
            return redirect()->intended('admin/dashboard');
        }
    }

    public function logout(Request $request)
    {
    $this->guard()->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
    }
    
	public function login(Request $request)
{
    try {
		 //$credentials = $request->only('email', 'password');
		 
         //dd($credentials); // Uncomment for debugging
         $email = $request->email;
         $password = $request->password;

			$user = User::where('email', $email)->first();

			if ($user && \Hash::check($password, $user->password)) {
				// Log in the user manually
				\Auth::login($user);
                if ($user->hasRole('admin')) {
                    // dd('Redirecting admin'); // Uncomment for debugging
                    return redirect()->intended('admin/dashboard');
                }
                return redirect()->intended('user/home');;
			}

    } catch (\Exception $err) {
        //dd($err); // Dump any unexpected error
        return redirect()->back();
    }
}





    
}
