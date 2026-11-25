<?php

namespace App\Repositories\Interface;

use App\Models\User;

interface AuthServiceInterface
{
    public function attemptLogin(string $email, string $password, bool $remember_me = false): bool;

    public function register(array $data): User;

    public function logout(): void;
}
