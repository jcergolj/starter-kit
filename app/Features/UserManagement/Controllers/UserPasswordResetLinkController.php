<?php

declare(strict_types=1);

namespace App\Features\UserManagement\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Password;
use Jcergolj\InAppNotifications\Facades\InAppNotification;

class UserPasswordResetLinkController extends Controller
{
    public function store(User $user): RedirectResponse
    {
        $status = Password::broker(config('fortify.passwords'))->sendResetLink([
            'id' => $user->id,
            'email' => $user->email,
        ]);

        match ($status) {
            Password::RESET_LINK_SENT => InAppNotification::success(__('Password reset link sent.')),
            Password::RESET_THROTTLED => InAppNotification::error(__('Please wait before sending another password reset link.')),
            default => InAppNotification::error(__('Password reset link could not be sent.')),
        };

        return to_route('users.index');
    }
}
