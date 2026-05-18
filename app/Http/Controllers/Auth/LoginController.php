<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
//use Illuminate\Support\Facades\Hash;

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

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function index()
    {
      return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. loginBy -> required
        // 2. login -> required
        // 3. password -> required|min:4


        $cred = [
            'email' => $request->email,
            'password' => $request->password
        ];
        if (Auth::attempt($cred)) {
            return redirect()->route('admin.dashboard');
        } else {
            return back()
                ->withErrors("You entered wrong credentials");
        }
//        $isUserAuthenticated = false; // initial value
//        if ($request->loginBy === "email") {
//            $userDetails = User::where('email', $request->login)->firstOrFail(); // result model object // 404 error
//            $result = $userDetails->result;
//        }
//        if (Hash::check($request->password, $result->password)) { //1234567890 === $10$lHBD9aBsacK4AfAWt/gCbeDpUBHJFc8S4My3K3SYbqcQiNnPoYEvy
//            Auth::login($result);
//            $isUserAuthenticated = true;
//        }
    }
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
