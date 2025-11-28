<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "email" => ["required", "string", "email"],
            "password" => ["required", "string",""],
            "role" => ["required", "string", "in:admin,owner"],
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // Attempt to authenticate the user 
        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey()); 
            throw ValidationException::withMessages([
                'email' => trans('auth.failed')
            ]);
        }

        $user = Auth::user(); 
        if (!in_array($user->role, ['admin', 'owner'])) {
            Auth::logout(); 
            throw ValidationException::withMessages([
                'email' => 'You are not authorized to login as admin/owner.'
            ]);
        }

        RateLimiter::clear($this->throttleKey()); 
    }

    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return; 
        }

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => RateLimiter::availableIn($this->throttleKey()),
            ]),
        ]); 
    }

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email').'|'.$this->ip()));
    }
}
