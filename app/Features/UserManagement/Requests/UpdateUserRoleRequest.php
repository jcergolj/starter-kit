<?php

declare(strict_types=1);

namespace App\Features\UserManagement\Requests;

use App\Enums\RoleEnum;
use App\Http\Requests\AppFormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRoleRequest extends AppFormRequest
{
    public function rules(): array
    {
        return [
            'role' => ['required', Rule::enum(RoleEnum::class)->only([RoleEnum::User, RoleEnum::Admin])],
        ];
    }
}
