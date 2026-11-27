<?php

namespace App\Http\Controllers;

use App\Enum\UserRole;
use App\Repositories\Interface\UserServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private UserServiceInterface $service
    ){}

    public function index(Request $request):View
    {
        $users = $this->service->getPaginated($request->q,10);

        return view('admin.users',compact('users'));
    }

    public function updateRole(Request $request,int $userId): JsonResponse
    {
        $role = UserRole::from($request->input('role'));

        $this->service->updateRole($userId,$role);

        return response()->json(['messages'=>'Роль обновлена']);
    }
}
