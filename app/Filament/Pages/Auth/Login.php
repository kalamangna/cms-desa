<?php

namespace App\Filament\Pages\Auth;

use App\Models\Setting;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    public function mount(): void
    {
        parent::mount();

        if (request()->boolean('timeout')) {
            $timeoutMinutes = (int) config('session.admin_idle_timeout', 30);

            Notification::make()
                ->warning()
                ->title('Sesi admin berakhir')
                ->body('Tidak ada aktivitas selama '.$timeoutMinutes.' menit. Masuk kembali.')
                ->send();
        }
    }

    public function getHeading(): string
    {
        return 'Login Sistem';
    }

    public function getSubheading(): ?string
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $name = Setting::where('key', 'village_name')->value('value');
                if (! empty($name)) {
                    $cleanName = preg_replace('/^desa\s+/i', '', trim((string) $name));

                    return 'Pemerintah Desa '.Str::title($cleanName);
                }
            }
        } catch (\Throwable $e) {
        }

        return 'Pemerintah Desa';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getLoginFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getRememberFormComponent(),
            ]);
    }

    protected function getLoginFormComponent(): Component
    {
        return TextInput::make('login')
            ->label('Username')
            ->placeholder('Masukkan username')
            ->required()
            ->autocomplete('username')
            ->autofocus();
    }

    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'username' => $data['login'],
            'password' => $data['password'],
        ];
    }

    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.login' => 'Username atau kata sandi salah.',
        ]);
    }
}
