<?php

declare(strict_types=1);

namespace App\Features\UserManagement\Controllers;

use App\Enums\RoleEnum;
use App\Features\UserManagement\Requests\UpdateUserRequest;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Jcergolj\InAppNotifications\Facades\InAppNotification;

class UserController extends Controller
{
    public function index(): View
    {
        $roles = Auth::user()->isSuperadmin() ? [RoleEnum::User, RoleEnum::Admin] : [RoleEnum::User];

        $users = User::whereIn('role', $roles)
            ->orderBy('id')
            ->paginate(15);

        return view('user-management::users.index', ['users' => $users]);
    }

    public function edit(User $user): View
    {
        Gate::authorize('manage', $user);

        return view('user-management::users.edit', ['user' => $user]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('manage', $user);

        $attributes = $request->validated();

        $emailChanged = $attributes['email'] !== $user->email;

        if ($emailChanged) {
            $attributes['email_verified_at'] = null;
        }

        $user->update($attributes);

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        InAppNotification::success(__('User updated.'));

        return to_route('users.index');
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('manage', $user);

        $user->delete();

        InAppNotification::success(__('User deleted.'));

        return to_route('users.index');
    }
}
