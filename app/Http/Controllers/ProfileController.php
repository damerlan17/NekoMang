<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $user->load('role');

        $user->loadCount([
            'libraries',
            'favorites',
            'readingProgress',
            'reviews',
        ]);

        return view('profile.index', [
            'user' => $user,
        ]);
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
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

            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=2048,max_height=2048',
            ],

            'avatar_alt' => [
                'nullable',
                'string',
                'max:255',
            ],
        ], [
            'username.required' => 'Введите имя пользователя.',
            'username.min' => 'Имя должно содержать минимум 3 символа.',
            'username.max' => 'Имя не должно превышать 50 символов.',
            'username.unique' => 'Это имя уже занято.',
            'email.required' => 'Введите электронную почту.',
            'email.email' => 'Введите корректную электронную почту.',
            'email.unique' => 'Эта электронная почта уже используется.',
            'avatar.image' => 'Выберите изображение.',
            'avatar.mimes' => 'Допустимые форматы: JPG, PNG и WEBP.',
            'avatar.max' => 'Размер аватара не должен превышать 2 МБ.',
            'avatar.dimensions' => 'Максимальное разрешение — 2048 × 2048.',
        ]);

        $oldAvatar = $user->avatar_url;
        $newAvatar = null;

        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
        }

        $user->username = $validated['username'];
        $user->email = $validated['email'];

        if ($request->hasFile('avatar')) {
            $newAvatar = $request->file('avatar')
                ->store('avatars/' . $user->id, 'public');

            if (!$newAvatar) {
                return back()
                    ->withInput($request->except('avatar'))
                    ->withErrors([
                        'avatar' => 'Не удалось сохранить изображение.',
                    ]);
            }

            $user->avatar_url = $newAvatar;
        }

        $user->avatar_alt = $user->avatar_url
            ? ($validated['avatar_alt'] ?? null)
            : null;

        try {
            $user->save();
        } catch (\Throwable $exception) {
            if ($newAvatar) {
                Storage::disk('public')->delete($newAvatar);
            }

            throw $exception;
        }

        if ($newAvatar && $oldAvatar) {
            $this->deleteAvatarFile($oldAvatar, $user->id);
        }

        return redirect()
            ->route('profile.index')
            ->with('success', 'Профиль обновлён — всё сохранилось.');
    }

    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        $oldAvatar = $user->avatar_url;

        $user->avatar_url = null;
        $user->avatar_alt = null;

        $user->save();

        $this->deleteAvatarFile($oldAvatar, $user->id);

        return back()
            ->with('success', 'Аватар удалён. Можно загрузить новый.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'max:72',
                'confirmed',
                'different:current_password',
            ],
        ], [
            'current_password.required' => 'Введите текущий пароль.',
            'current_password.current_password' => 'Текущий пароль указан неверно.',
            'password.required' => 'Введите новый пароль.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
            'password.max' => 'Пароль слишком длинный.',
            'password.confirmed' => 'Пароли не совпадают.',
            'password.different' => 'Новый пароль должен отличаться от текущего.',
        ]);

        $user = $request->user();

        $user->password = Hash::make($validated['password']);

        $user->setRememberToken(Str::random(60));

        $user->save();

        $request->session()->regenerate();

        return redirect()
            ->route('profile.index')
            ->with('success', 'Пароль изменён. Теперь он новый и надёжный.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return back()->with(
                'error',
                'Удаление аккаунта администратора недоступно.'
            );
        }

        $request->validate([
            'delete_password' => [
                'required',
                'current_password',
            ],

            'confirm_delete' => [
                'required',
                'accepted',
            ],
        ], [
            'delete_password.required' => 'Введите текущий пароль.',
            'delete_password.current_password' => 'Пароль указан неверно.',
            'confirm_delete.accepted' => 'Подтвердите удаление аккаунта.',
        ]);

        $avatar = $user->avatar_url;
        $userId = $user->id;

        $user->delete();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $this->deleteAvatarFile($avatar, $userId);

        return redirect()
            ->route('home')
            ->with('success', 'Аккаунт удалён. Спасибо, что были с нами.');
    }

    private function deleteAvatarFile(
        ?string $path,
        int $userId
    ): void {
        if (
            $path &&
            str_starts_with($path, 'avatars/' . $userId . '/') &&
            !str_contains($path, '..')
        ) {
            Storage::disk('public')->delete($path);
        }
    }
}
