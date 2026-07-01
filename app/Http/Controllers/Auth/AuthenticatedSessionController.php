<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // $user = auth()->user();
        
        // if(!empty(Auth::check())){
        //     if(Auth::user()->role_id == 1){
        //         return redirect('/admin/dashboard');
        //     }else if(Auth::user()->role_id == 2){
        //         return redirect('/instructor/dashboard');
        //     }else if(Auth::user()->role_id == 3){
        //         return redirect('/student/dashboard');
        //     }
        // }
        // return redirect('/')->with('error', 'The Password or Email is incorrect!'); // fallback

        // return redirect()->intended(RouteServiceProvider::HOME);

        // Custom role base redirection
        return redirect()->intended(RouteServiceProvider::redirectTo());
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
