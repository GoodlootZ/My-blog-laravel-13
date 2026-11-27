<?php

namespace App\Service;

use App\Models\User;
use App\Repositories\Interface\AuthServiceInterface;
use Illuminate\Support\Facades\Auth;

class AuthService implements AuthServiceInterface
{
    //бизнесс операции связанные с юзером

    public function attemptLogin(string $email, string $password, bool $remember_me = false): bool
    {
        return Auth::attempt(['email'=>$email,'password'=>$password], $remember_me);
    }

    public function register(array $data): User
    {
        $user = User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>$data['password']
        ]);

        $user->sendEmailVerificationNotification();

        return $user;
    }

    public function logout(): void
    {
        Auth::logout();

        //Необязательно пересоздаем токен и обрываем сессию

        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
}
