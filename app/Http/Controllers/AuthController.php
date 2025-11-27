<?php
namespace App\Http\Controllers;

use App\Enums\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role_id != Role::ADMIN->value) {
                Auth::logout();
                return back()->with('error', 'You are not allowed to login from here');
            }

            if (! $user->email_verified_at) {
                Auth::logout();
                return back()->with('error', 'Your account is not verified');
            }

            return redirect()->route('admin.dashboard')->with('success', 'Logged in successfully');
        }

        return back()->with('error', 'Invalid credentials');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('success', 'Logged out Successfully');
    }
}
