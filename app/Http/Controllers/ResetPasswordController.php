<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResetPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ResetPasswordController extends Controller
{
    public function showResetForm(string $token):View
    {
        return view('reglog.reset-password',['token'=>$token]);
    }

    public function resetPassword(ResetPasswordRequest $request):RedirectResponse
    {
        $status = Password::reset(
            $request->only('email', 'password','password_confimation','token'),
            function ($user,$password){
                $user->password = $password;
                $user->save();

                Auth::login($user);
            }
        );

        if($status === Password::PASSWORD_RESET){
            return redirect()->route('posts.index')->with('messages',__($status));
        }
        return back()->withErrors(['email'=>__($status)]);
    }
}
