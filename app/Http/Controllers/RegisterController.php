<?php
namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\UserRegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    public function showUserForm()
    {
        return view('register.user');
    }

    public function showAdminForm()
    {
        return view('register.admin');
    }

    public function userRegister(UserRegisterRequest $request)
    {
        $this->createUser($request, Role::USER);

        return redirect()->route('verify.form')
            ->with('success', 'Check your email for OTP.');
    }

    public function adminRegister(UserRegisterRequest $request)
    {
        $this->createUser($request, Role::ADMIN);

        return redirect()->route('verify.form')
            ->with('success', 'Check your email for OTP.');
    }

    private function createUser(UserRegisterRequest $request, Role $role)
    {
        $code = rand(100000, 999999);

        $user = User::create([
            'first_name'        => $request->first_name,
            'last_name'         => $request->last_name,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'role_id'           => $role->value,
            'verification_code' => $code,
        ]);

        $this->sendVerificationCode($user, $code);

        return $user;
    }

    private function sendVerificationCode(User $user, int $code)
    {
        Mail::raw("Your verification code is: $code", function ($message) use ($user) {
            $message->to($user->email)->subject('Verify Your Email');
        });
    }

    public function showVerifyForm()
    {
        return view('varify');
    }

    public function verifyCode(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code'  => 'required|numeric',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || $user->verification_code != $request->code) {
            return back()->with('error', 'Invalid verification code');
        }

        $user->email_verified_at = now();
        $user->verification_code = null;
        $user->save();

        return redirect()->route('home')->with('success', 'Email verified successfully.');
    }
}
