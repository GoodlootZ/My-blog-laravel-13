<?php

namespace App\Repositories\Interface;

use App\Enum\UserRole;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserServiceInterface
{
    public function updateRole(int $id,UserRole $role): bool;

    public function getPaginated(?string $search, int $perPage): LengthAwarePaginator;
}
