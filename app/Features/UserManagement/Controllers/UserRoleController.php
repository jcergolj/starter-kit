<?php

declare(strict_types=1);

namespace App\Features\UserManagement\Controllers;

use App\Features\UserManagement\Requests\UpdateUserRoleRequest;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Jcergolj\InAppNotifications\Facades\InAppNotification;

class UserRoleController extends Controller
{
    public function update(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
        $user->update($request->validated());

        InAppNotification::success(__('User role updated.'));

        return to_route('users.index');
    }
}
