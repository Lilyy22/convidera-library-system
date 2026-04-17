<?php

namespace App\Http\Controllers;

use App\Contracts\UserServiceInterface;
use App\Http\Requests\AssignStaffRoleRequest;
use App\Http\Resources\AdminUserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminUserController extends Controller
{
    public function __construct(private UserServiceInterface $userService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', User::class);
        $perPage = (int) $request->query('per_page', 15);
        $users = $this->userService->listForAdmin(max(1, min($perPage, 100)));

        return AdminUserResource::collection($users);
    }

    public function assignStaffRole(AssignStaffRoleRequest $request, User $user)
    {
        $this->authorize('assignStaffRole', User::class);
        $updatedUser = $this->userService->assignStaffRole($user);

        return response()->json([
            'message' => 'Role assignment completed: user is now staff.',
            'user' => new AdminUserResource($updatedUser),
        ]);
    }
}
