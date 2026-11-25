<?php

namespace App\Http\Controllers;

use App\Http\Requests\ForgotPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    public function showForgotForm():View
    {
        return view('reglog.forgot-password');
    }

    public function sendResetLink(ForgotPasswordRequest $request):RedirectResponse
    {
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if($status === Password::RESET_LINK_SENT){
            // __() - функция локализации
            return back()->with('messages',__($status));
        }

        return back()->withErrors(['email'=>__($status)]);
    }
}
