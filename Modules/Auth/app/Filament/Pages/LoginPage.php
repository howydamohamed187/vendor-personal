<?php

namespace Modules\Auth\Filament\Pages;

use DanHarrin\LivewireRateLimiting\WithRateLimiting;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Models\Contracts\FilamentUser;
use Filament\Pages\SimplePage;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Size;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\ValidationException;

class LoginPage extends SimplePage
{
    use InteractsWithForms;
    use WithRateLimiting;

    protected string $view = 'auth::filament.pages.login-page';

    public static function getLabel(): string
    {
        return __('menu.edit_profile');
    }

    public ?array $data = [];

    public function mount(): void
    {
        if (Filament::auth()->check()) {
            redirect()->intended(Filament::getUrl());
        }

        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('step')->default(1),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getRememberFormComponent(),
            ])
            ->statePath('data');
    }

    public function authenticate()
    {
        $data = $this->form->getState();

        return $this->loginProcess($data);
    }

    public function loginProcess($data)
    {
        if (! Filament::auth()->attempt($this->getCredentialsFromFormData($data), $data['remember'] ?? false)) {
            $this->throwFailureValidationException();
        }

        $user = Filament::auth()->user();

        if ($user->expired_at && now()->greaterThan($user->expired_at) || ! $user->status) {
            auth()->logout();
            $this->throwFailureValidationException();
        }
        if ($user->roles->isEmpty()) {
            Filament::auth()->logout();
            $this->throwFailureValidationException();
        }

        if ($user instanceof FilamentUser && ! $user->canAccessPanel(Filament::getCurrentPanel())) {
            Filament::auth()->logout();
            $this->throwFailureValidationException();
        }

        $user->update(['email_verified_at' => now(), 'last_login_at' => now()]);
        session()->regenerate();

        return redirect()->intended('/admin');
    }

    public function getEmailFormComponent()
    {
        return TextInput::make('email')
            ->label(__('resources.labels.email'))->required()
            ->live();
    }

    public function getPasswordFormComponent()
    {
        return TextInput::make('password')
            ->label(__('resources.labels.password'))
            ->hint(filament()->hasPasswordReset() ? new HtmlString(Blade::render('<x-filament::link :href="filament()->getRequestPasswordResetUrl()"> {{ __(\'auth.forget_password\') }}</x-filament::link>')) : null)
            ->password()
            ->revealable()
            ->autocomplete('current-password')
            ->required();
    }

    public function getRememberFormComponent()
    {
        return Checkbox::make('remember')
            ->label(__('auth.remember_me'));
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.password' => __('auth.failed'),
        ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('authenticate')
                ->label(__('auth.sign_in'))
                ->size(Size::Large)
                ->color('primary')
                ->extraAttributes(['class' => 'w-full'])->action('authenticate'),

            // Action::make('requestPasswordReset')
            //     ->label(__('Forgot your password?'))
            //     ->url(filament()->getRequestPasswordResetUrl())
            //     ->link(),
        ];
    }

    protected function hasFullWidthFormActions(): bool
    {
        return true;
    }

    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'email' => $data['email'],
            'password' => $data['password'],

        ];
    }

    public function getTitle(): string|Htmlable
    {
        return __('auth.sign_in');
    }

    public function getHeading(): string|Htmlable
    {
        return __('auth.sign_in');
    }
}
