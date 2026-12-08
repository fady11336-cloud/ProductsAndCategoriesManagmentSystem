<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Gate;
class ChangeRoleController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        $role = Role::where('name','admin')->firstOrFail();

        $user -> update([
            'role_id' => $role->id,
        ]);

        $user->refresh();

        return response()->json([
            'success' => true,
            'message' => 'role changed successfully',
            'data' => new UserResource($user),
        ]);
    }
}
