<?php

namespace App\Repositories;

use App\Enum\UserRole;
use App\Models\User;
use App\Repositories\Interface\AuthRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Override;

class AuthRepository implements AuthRepositoryInterface
{
    //Работа с базой данных юзеров

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }


    public function updateRole(int $id, UserRole $role): bool
    {
        return User::where('id',$id)->update([
            'role'=>$role->value
        ]);
    }

    public function getPaginated(?string $search, int $perPage): LengthAwarePaginator
    {
        //Отображение юзеров с функцией поиска
        $query = User::latest();

        if ($search = trim((string)$search)){
            $query->where(function ($q) use ($search){
                $q->where('id',"%{$search}%")
                    ->orWhere('name','like',"%{$search}%")
                    ->orWhere('role','like',"%{$search}%")
                    ->orWhere('email','like',"%{$search}%");
            });
        }

        $users = $query->paginate($perPage)
            ->withQueryString();

        return $users;
    }
}
