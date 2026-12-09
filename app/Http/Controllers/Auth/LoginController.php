<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'email' => [
                    'bail',
                    'required',
                    'string',
                    'email',
                    'max:255',
                ],

                'password' => [
                    'bail',
                    'required',
                    'string',
                    'not_regex:/\x00/',
                ],

                'remember' => [
                    'nullable',
                    'boolean',
                ],
            ],
            [
                'email.required' =>
                    'Введите электронную почту.',

                'email.email' =>
                    'Введите корректную электронную почту.',

                'password.not_regex' => 'Пароль содержит недопустимый символ.',

                'password.required' =>
                    'Введите пароль.',
            ]
        );

        $key = 'login:' . Str::lower(
                $validated['email']
            ) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {

            $seconds = RateLimiter::availableIn($key);

            return back()
                ->withErrors([
                    'email' =>
                        'Слишком много попыток. '
                        . 'Подождите ' . $seconds
                        . ' сек. и попробуйте снова.',
                ])
                ->withInput(
                    $request->only('email', 'remember')
                );
        }

        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password'],
        ];

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {

            RateLimiter::hit($key, 60);

            return back()
                ->withErrors([
                    'email' =>
                        'Кажется, почта или пароль не совпали. '
                        . 'Попробуйте ещё раз.',
                ])
                ->withInput(
                    $request->only('email', 'remember')
                );
        }

        RateLimiter::clear($key);

        $request->session()->regenerate();

        return redirect()
            ->intended(route('home'))
            ->with(
                'success',
                'С возвращением! Рады видеть вас снова.'
            );
    }
}
