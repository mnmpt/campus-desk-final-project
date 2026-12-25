<?php

namespace App\Filament\Auth;

use Filament\Auth\Pages\Login as FilamentLogin;
use Filament\Schemas\Components\Component;
use Illuminate\Validation\ValidationException;

class Login extends FilamentLogin
{
    protected function getEmailFormComponent(): Component
    {
        return parent::getEmailFormComponent()->markAsRequired(false);
    }

    protected function getPasswordFormComponent(): Component
    {
        return parent::getPasswordFormComponent()->markAsRequired(false);
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.email' => 'Incorrect email or password.',
        ]);
    }
}
