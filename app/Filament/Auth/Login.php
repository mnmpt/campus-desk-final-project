<?php

namespace App\Filament\Auth;

use Filament\Actions\Action;
use Filament\Auth\Pages\Login as FilamentLogin;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Unexposed;
use Illuminate\Contracts\Support\Htmlable;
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

    #[Unexposed]
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                Flex::make([
                    $this->getRememberFormComponent(),
                    Actions::make([$this->registerAction()])->alignEnd(),
                ])
                    ->alignBetween()
                    ->verticallyAlignCenter(),
            ]);
    }

    #[Unexposed]
    public function getSubheading(): string|Htmlable|null
    {
        if (filled($this->userUndertakingMultiFactorAuthentication)) {
            return parent::getSubheading();
        }

        return null;
    }

    #[Unexposed]
    public function registerAction(): Action
    {
        return Action::make('register')
            ->link()
            ->label('Create account')
            ->url(filament()->getRegistrationUrl());
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.email' => 'Incorrect email or password.',
        ]);
    }
}
