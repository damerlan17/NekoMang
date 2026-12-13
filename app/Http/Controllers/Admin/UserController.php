<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $search = is_string($search)
            ? mb_substr(trim($search), 0, 100)
            : '';

        $role = $request->query('role', '');

        $role = is_string($role) ? $role : '';

        $roles = Role::orderBy('name')->get();

        if (!$roles->contains('slug', $role)) {
            $role = '';
        }

        $query = User::query()->with('role');

        if ($search !== '') {
            $pattern = '%' . str_replace(
                    ['!', '%', '_'],
                    ['!!', '!%', '!_'],
                    $search
                ) . '%';

            $query->where(function ($builder) use ($pattern) {
                $builder
                    ->whereRaw(
                        "username LIKE ? ESCAPE '!'",
                        [$pattern]
                    )
                    ->orWhereRaw(
                        "email LIKE ? ESCAPE '!'",
                        [$pattern]
                    );
            });
        }

        if ($role !== '') {
            $query->whereHas(
                'role',
                fn ($builder) => $builder->where('slug', $role)
            );
        }

        $users = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => $roles,
            'search' => $search,
            'role' => $role,

            'totalUsers' => User::count(),

            'readersCount' => User::whereHas(
                'role',
                fn ($builder) => $builder->where('slug', 'reader')
            )->count(),

            'moderatorsCount' => User::whereHas(
                'role',
                fn ($builder) => $builder->where('slug', 'moderator')
            )->count(),

            'adminsCount' => User::whereHas(
                'role',
                fn ($builder) => $builder->where('slug', 'admin')
            )->count(),
        ]);
    }

    public function edit(
        Request $request,
        User $user
    ): View {
        $this->protectAccount($request, $user);

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => Role::whereIn(
                'slug',
                ['reader', 'moderator']
            )->orderBy('name')->get(),
        ]);
    }

    public function update(
        Request $request,
        User $user
    ): RedirectResponse {
        $this->protectAccount($request, $user);

        $data = $request->validate([
            'username' => [
                'required',
                'string',
                'min:3',
                'max:50',
                Rule::unique('users', 'username')
                    ->ignore($user->id),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],

            'role_id' => [
                'required',
                'integer',
                Rule::exists('roles', 'id')
                    ->where(function ($query) {
                        $query->whereIn(
                            'slug',
                            ['reader', 'moderator']
                        );
                    }),
            ],
        ], [
            'username.required' => 'Введите имя пользователя.',
            'username.min' => 'Минимальная длина имени — 3 символа.',
            'username.max' => 'Максимальная длина имени — 50 символов.',
            'username.unique' => 'Это имя уже используется.',
            'email.required' => 'Введите email.',
            'email.email' => 'Введите корректный email.',
            'email.unique' => 'Этот email уже используется.',
            'role_id.required' => 'Выберите роль пользователя.',
            'role_id.exists' => 'Можно назначить только роль читателя или модератора.',
        ]);

        DB::transaction(function () use ($request, $user, $data) {
            $this->lockRoles();

            $actor = User::query()
                ->lockForUpdate()
                ->findOrFail($request->user()->id);

            abort_unless(
                $actor->isAdmin() && !$actor->isBlocked(),
                403
            );

            $target = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            $this->protectAccount($request, $target);

            $newRole = Role::findOrFail($data['role_id']);

            abort_unless(
                in_array(
                    $newRole->slug,
                    ['reader', 'moderator'],
                    true
                ),
                403,
                'Назначение этой роли запрещено.'
            );

            $emailChanged = $target->email !== $data['email'];

            $roleChanged =
                (int) $target->role_id !== (int) $newRole->id;

            $target->username = $data['username'];
            $target->email = $data['email'];
            $target->role_id = $newRole->id;

            if ($emailChanged) {
                DB::table('password_reset_tokens')
                    ->where('email', $target->getOriginal('email'))
                    ->delete();

                $target->email_verified_at = null;
            }

            if ($emailChanged || $roleChanged) {
                $target->setRememberToken(Str::random(60));

                DB::table('sessions')
                    ->where('user_id', $target->id)
                    ->delete();
            }

            $target->save();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Данные пользователя обновлены.');
    }

    public function confirmDelete(
        Request $request,
        User $user
    ): View {
        $this->protectAccount($request, $user);

        $user->load('role');

        $user->loadCount([
            'libraries',
            'favorites',
            'readingProgress',
            'reviews',
        ]);

        return view('admin.users.delete', [
            'user' => $user,
        ]);
    }

    public function destroy(
        Request $request,
        User $user
    ): RedirectResponse {
        $this->protectAccount($request, $user);

        $request->validate([
            'confirmation' => [
                'required',
                'accepted',
            ],
        ], [
            'confirmation.required' =>
                'Подтвердите удаление пользователя.',
            'confirmation.accepted' =>
                'Подтвердите удаление пользователя.',
        ]);

        $avatarPath = DB::transaction(function () use ($request, $user) {
            $this->lockRoles();

            $actor = User::query()
                ->lockForUpdate()
                ->findOrFail($request->user()->id);

            abort_unless(
                $actor->isAdmin() && !$actor->isBlocked(),
                403
            );

            $target = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            $this->protectAccount($request, $target);

            $avatarPath = $target->avatar_url;

            DB::table('password_reset_tokens')
                ->where('email', $target->email)
                ->delete();

            DB::table('sessions')
                ->where('user_id', $target->id)
                ->delete();

            $target->delete();

            return $avatarPath;
        });

        if (
            $avatarPath
            && str_starts_with($avatarPath, 'avatars/')
            && !str_contains($avatarPath, '..')
            && !User::where('avatar_url', $avatarPath)->exists()
        ) {
            Storage::disk('public')->delete($avatarPath);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Пользователь успешно удалён.');
    }

    private function protectAccount(
        Request $request,
        User $user
    ): void {
        abort_if(
            (int) $request->user()->id === (int) $user->id,
            403,
            'Нельзя управлять собственным аккаунтом через этот раздел.'
        );

        abort_if(
            $user->isAdmin(),
            403,
            'Аккаунт администратора защищён от изменения и удаления.'
        );
    }

    private function lockRoles(): void
    {
        Role::query()
            ->orderBy('id')
            ->lockForUpdate()
            ->get();
    }
}
