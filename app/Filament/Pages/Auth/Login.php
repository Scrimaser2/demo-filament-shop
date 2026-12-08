<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;

class Login extends BaseLogin
{
    public function mount(): void
    {
        parent::mount();

        if (! app()->environment('local', 'demo') || ! config('demo.login.enabled')) {
            return;
        }

        $email = config('demo.login.email');
        $password = config('demo.login.password');

        if (! is_string($email) || trim($email) === '' || ! is_string($password) || $password === '') {
            return;
        }

        $this->form->fill([
            'email' => trim($email),
            'password' => $password,
            'remember' => true,
        ]);
    }
}
