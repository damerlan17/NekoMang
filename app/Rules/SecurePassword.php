<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SecurePassword implements ValidationRule
{
    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {
        if (!is_string($value)) {
            $fail('Введите корректный пароль.');
            return;
        }

        if (mb_strlen($value) < 8) {
            $fail('Пароль должен содержать минимум 8 символов.');
            return;
        }

        if (strlen($value) > 72) {
            $fail('Пароль не должен превышать 72 байта.');
            return;
        }

        if (!preg_match('/\p{L}/u', $value)) {
            $fail('Пароль должен содержать хотя бы одну букву.');
            return;
        }

        if (!preg_match('/[0-9]/', $value)) {
            $fail('Пароль должен содержать хотя бы одну цифру.');
        }
    }
}
