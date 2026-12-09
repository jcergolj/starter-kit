<x-layouts.app :title="__('Users')">
    <section class="mx-auto w-full lg:max-w-4xl">
        <x-text.heading size="xl">{{ __('Users') }}</x-text.heading>
        @if ($users->isEmpty())
            <p class="mt-4 text-sm">{{ __('No users found.') }}</p>
        @else
            <x-page-card class="mt-4 overflow-x-auto">
                <table class="table w-full">
                    <thead>
                        <tr>
                            <th>{{ __('Username') }}</th>
                            <th>{{ __('Name') }}</th>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Role') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td class="text-sm">{{ $user->username }}</td>
                                <td class="text-sm">{{ $user->name }}</td>
                                <td class="text-sm">{{ $user->email }}</td>
                                <td class="text-sm">{{ $user->role->trans() }}</td>
                                <td class="text-sm">
                                    @if ($user->isBlocked())
                                        <span class="badge badge-error">{{ __('Blocked') }}</span>
                                    @else
                                        <span class="badge badge-success">{{ __('Active') }}</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        @can('manageAccess', $user)
                                            <form
                                                method="POST"
                                                action="{{ route('users.role.update', $user) }}"
                                                data-turbo-confirm="{{ __('Change the role for :username?', ['username' => $user->username]) }}"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <input
                                                    type="hidden"
                                                    name="role"
                                                    value="{{ $user->isAdmin() ? \App\Enums\RoleEnum::User->value : \App\Enums\RoleEnum::Admin->value }}"
                                                />
                                                <button type="submit" class="btn btn-secondary btn-sm">
                                                    {{ $user->isAdmin() ? __('Make user') : __('Make admin') }}
                                                </button>
                                            </form>

                                            <form
                                                method="POST"
                                                action="{{ route('users.password-reset-link.store', $user) }}"
                                            >
                                                @csrf
                                                <button type="submit" class="btn btn-secondary btn-sm">
                                                    {{ __('Send password reset link') }}
                                                </button>
                                            </form>
                                        @endcan

                                        @can('manage', $user)
                                            <a
                                                href="{{ route('users.edit', $user) }}"
                                                class="btn btn-sm btn-edit"
                                            >{{ __('Edit') }}</a>

                                            @if ($user->isBlocked())
                                                <a
                                                    href="{{ route('blocked-users.destroy', $user) }}"
                                                    class="btn btn-secondary btn-sm"
                                                    data-turbo-method="delete"
                                                    data-turbo-confirm="{{ __('Are you sure you want to unblock this user?') }}"
                                                >{{ __('Unblock') }}</a>
                                            @else
                                                <a
                                                    href="{{ route('blocked-users.store', $user) }}"
                                                    class="btn btn-secondary btn-sm"
                                                    data-turbo-method="post"
                                                    data-turbo-confirm="{{ __('Are you sure you want to block this user?') }}"
                                                >{{ __('Block') }}</a>
                                            @endif

                                            <a
                                                href="{{ route('users.destroy', $user) }}"
                                                class="btn btn-error btn-sm"
                                                data-turbo-method="delete"
                                                data-turbo-confirm="{{ __('Are you sure you want to delete this user?') }}"
                                            >{{ __('Delete') }}</a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $users->links() }}
            </x-page-card>
        @endif
    </section>
</x-layouts.app>
