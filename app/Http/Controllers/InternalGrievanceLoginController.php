<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Contracts\LogoutResponse;
use Laravel\Fortify\Http\Requests\LoginRequest;

class InternalGrievanceLoginController extends \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController
{
    public function Grievancestore(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        $user = User::where('email', config('services.grievance_email.email'))->where('user_type', 1)->first();
    
        if(!filled($user)) {
            return back()->withErrors([
                'email' => 'The credentials you entered are incorrect.',
            ]);
        }

        $validEmail = $user->email;
        $validPassword = $user->password;
        
        if (strcasecmp($request->email, $validEmail) === 0 && Hash::check($request->password, $validPassword)) {
            session(['custom_logged_in' => true]);
    
            if ($request->has('remember')) {
                $token = base64_encode($request->email . '|' . $request->password);
                cookie()->queue('custom_remember_token', $token, 60 * 24 * 30);
            }
    
            return redirect()->route('internal-grievance');
        } else {
            return back()->withErrors([
                'credentials' => 'The credentials you entered are incorrect.',
            ]);
        }
    }

    public function adminLogout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->forget(Auth::getName('web'));
        $request->session()->forget(Auth::getRecallerName('web'));
        return app(LogoutResponse::class);
    }

    public function internalGrievance(Request $request) {
        if (!session('custom_logged_in')) {
            $cookieToken = $request->cookie('custom_remember_token');
            if ($cookieToken) {
                $decoded = explode('|', base64_decode($cookieToken));
                $email = $decoded[0] ?? '';
                $password = $decoded[1] ?? '';

                $user = User::where('email', config('services.grievance_email.email'))->where('user_type', 1)->first();
    
                if(filled($user)){
                    $userMail = $user->email;
                    $userPassword = $user->password;
                    if(filled($userMail) && filled($password)){
                        if ($email === $userMail && Hash::check($password, $userPassword)) {
                            session(['custom_logged_in' => true]);
                        } else {
                            return redirect()->route('home')->withErrors(['You must log in.']);
                        }
                    } else {
                        return redirect()->route('home')->withErrors(['Something Went Wrong']);
                    }
                } else {
                    return redirect()->route('home')->withErrors(['Something Went Wrong']);
                }
                
            } else {
                return redirect()->route('home')->withErrors(['You must log in.']);
            }
        }
    
        return view('web.layouts.internal-grievance');
    }
}
