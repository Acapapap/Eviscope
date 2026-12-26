<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $user = User::where('email', $this->input('email'))->first();

        // Check inactive account
        if ($user && $user->account_status === 'inactive') {
            if (Hash::check($this->input('password'), $user->password)) {

                \App\Services\AuditLogger::record([
                    'user_id' => $user->id,
                    'action_type' => 'Login',
                    'action_desc' => $user->name . ' attempted to log in but the account is deactivated.',
                    'module' => 'Authentication',
                    'action_status' => 'Failed',
                ]);

                throw ValidationException::withMessages([
                    'email' => 'Your account has been deactivated. Please contact the administrator.',
                ]);
            }
        }

        // Authenticate active account
        if (
            !Auth::attempt(
                $this->only('email', 'password') + ['account_status' => 'active'],
                $this->boolean('remember')
            )
        ) {
            RateLimiter::hit($this->throttleKey());

            \App\Services\AuditLogger::record([
                'user_id' => $user?->id,
                'action_type' => 'Login',
                'action_desc' => 'Failed login attempt for email: ' . $this->input('email'),
                'module' => 'Authentication',
                'action_status' => 'Failed',
            ]);

            throw ValidationException::withMessages([
                'email' => 'Invalid username or password',
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        // Record successful login
        $authenticatedUser = Auth::user();

        \App\Services\AuditLogger::record([
            'user_id' => $authenticatedUser->id,
            'action_type' => 'Login',
            'action_desc' => $authenticatedUser->name . ' logged in successfully.',
            'module' => 'Authentication',
            'action_status' => 'Success',
        ]);
    }


    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')) . '|' . $this->ip());
    }
}
