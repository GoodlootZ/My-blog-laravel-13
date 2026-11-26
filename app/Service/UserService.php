<?php

namespace App\Service;

use App\Enum\UserRole;
use App\Repositories\Interface\AuthRepositoryInterface;
use App\Repositories\Interface\UserServiceInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class UserService implements UserServiceInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        private AuthRepositoryInterface $authRepository
    ){}

    public function updateRole(int $id, UserRole $role): bool
    {
        return $this->authRepository->updateRole($id,$role);
    }

    public function getPaginated(?string $search, int $perPage): LengthAwarePaginator
    {
        return $this->authRepository->getPaginated($search,$perPage);
    }
}
