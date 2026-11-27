<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Repositories\Interface\AuthRepositoryInterface;
use App\Repositories\Interface\AuthServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
class AuthController extends Controller
{
    public function __construct(
        private AuthServiceInterface $auth
    ){}

    public function showLogin(): View
    {
        return view('reglog.login');
    }

    public function showRegister(): View
    {
        return view('reglog.register');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if(!$this->auth->attemptLogin($data['email'], $data['password'], $data['remember_me']??false)){
            return back()->withErrors(['email'=>'неверная почта или пароль']);
        }

        //Новая сессия
        $request->session()->regenerate();

        return redirect()->intended(route('posts.index'))->with('messages','Вход успешен');
    }

    public function register(AuthRequest $request): RedirectResponse
    {
        $this->auth->register($request->validated());

        $this->auth->attemptLogin($request->email, $request->password);

        //Новая сессия
        $request->session()->regenerate();

        return redirect()->route('verification.notice')->with('messages','Регистрация успешна');
    }

    public function logout(): RedirectResponse
    {
        $this->auth->logout();

        return redirect()->route('posts.index')->with('messages','Вы вышли из аккаута');
    }
}
