<?php

namespace App\Repositories\Interface;

use App\Enum\UserRole;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface AuthRepositoryInterface
{
    public function create(array $data): User;

    public function findByEmail(string $email): ?User;

    public function updateRole(int $id, UserRole $role): bool;

    public function getPaginated(?string $search, int $perPage): LengthAwarePaginator;
}
