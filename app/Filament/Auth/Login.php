<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login as FilamentLogin;
use Illuminate\Validation\ValidationException;

class Login extends FilamentLogin
{
    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.email' => 'Incorrect email or password.',
        ]);
    }
}
