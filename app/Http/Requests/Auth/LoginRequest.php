<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'UserName' => ['required', 'string'],
            'password' => ['required', 'string'],
            'type' => ['nullable', 'string'],
            'secretary_password' => ['nullable', 'string'],
            'president_password' => ['nullable', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = $this->only('UserName', 'password', 'type', 'secretary_password', 'president_password');

        // Fetch users by roles
        $user = User::where('UserName', $credentials['UserName'])->first();
        $casier = User::where('Role', 'Casier')->first();
        $secretary = User::where('Role', 'Secretary')->first();
        $president = User::where('Role', 'President')->first();

        if (!$user) {
            RateLimiter::hit($this->throttleKey());
            throw ValidationException::withMessages([
                'UserName' => trans('auth.failed'),
            ]);
        }

        // Normal User login logic
        if ($credentials['type'] === "user" || $user->Role === "User") {
            if (Hash::check($credentials['password'], $user->Password)) {
                Auth::login($user);
                RateLimiter::clear($this->throttleKey());
                return;
            }
        }

        if ($credentials['type'] === "admin") {
            if (
                $casier && $secretary && $president &&
                Hash::check($credentials['password'], $casier->Password) &&
                (
                    Hash::check($credentials['secretary_password'], $secretary->Password) ||
                    Hash::check($credentials['president_password'], $president->Password)
                )
            ) {
                Auth::login($user);
                RateLimiter::clear($this->throttleKey());
                return;
            }
        }
        RateLimiter::hit($this->throttleKey());
        throw ValidationException::withMessages([
            'UserName' => trans('auth.failed'),
        ]);
    }

    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'UserName' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('UserName')) . '|' . $this->ip());
    }
}
