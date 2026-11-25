<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
// use Filament\Forms\Form;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
// use Filament\Auth\Pages\Login as BaseAuth;
use Illuminate\Support\Facades\Session;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Schemas\Components\Utilities\Get;
// use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Illuminate\Validation\ValidationException;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;


class LoginPage extends Login
{
    // public bool $showCodeField = false;
    //  protected string $view = 'filament.pages.auth.login-page';
    // public function getView(): string
    //     {
    //         return 'filament.pages.auth.login-page';
    //     }
    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                $this->getphoneFormComponent(),
                $this->getConfirmCodeFormComponent(),

            ])
              ->statePath('data');
    }

    protected function getphoneFormComponent(): Component
    {
        return
            TextInput::make('phone')
                ->suffix('دریافت رمز یکبار مصرف')
                ->suffixAction(
                    Action::make('verification_code')
                        ->icon('heroicon-m-envelope')
                        ->label('دریافت  رمز یکبار مصرف')
                        ->requiresConfirmation()
                        ->action(static function (Get $get, $state) {
                            $phone = $get('phone');
                            $user = User::where('phone', $phone)->first();
                            if ($user) {
                                $verfication_code = rand(1111, 9999);

                                //کد سامانه پیامک
                                Session::put('code', $verfication_code);
                                // if ($response) {
                                if ($user) {
                                    Notification::make()
                                        ->title('.رمز یکبار مصرف  ارسال شد'.$verfication_code)
                                        ->success()
                                        ->send();
                                    Session::put('code', $verfication_code);
                                    $user->code = $verfication_code;
                                    $user->save();
                                }
                                // dd(Session::get('code'));
                            } else {
                                Notification::make()
                                    ->title('ابتدا در سایت ثبت نام کنید')
                                    ->warning()
                                    ->send();
                            }
                        }),

                )
                ->label('تلفن همراه')
                ->required()
                ->id('phone')
                ->autocomplete()
                ->autofocus();

    }
    protected function getConfirmCodeFormComponent(): Component
    {
        return
            TextInput::make('code')

                ->label('رمز یکبار مصرف')
                ->visible(fn() => Session::get('code'))
                ->required()
                ->id("codeField")
                ->autocomplete()
                ->dehydrated(true)
                // ->visible(fn() => $this->showCodeField)
                ->autofocus();
                  }
    public function authenticate(): ?LoginResponse
    {
        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            Notification::make()
                ->title(__('filament-panels::pages/auth/login.notifications.throttled.title', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]))
                ->body(array_key_exists('body', __('filament-panels::pages/auth/login.notifications.throttled') ?: []) ? __('filament-panels::pages/auth/login.notifications.throttled.body', [
                    'seconds' => $exception->secondsUntilAvailable,
                    'minutes' => ceil($exception->secondsUntilAvailable / 60),
                ]) : null)
                ->danger()
                ->send();

            return null;
        }

        $data = $this->form->getState();
        $user=User::where($this->getCredentialsFromFormData($data))->first();
            if (is_null($user)) {
            $this->throwFailureValidationException();

        }
        Filament::auth()->loginUsingId($user->id);
        $user = Filament::auth()->user();


        if (
            ($user instanceof FilamentUser) &&
            (!$user->canAccessPanel(Filament::getCurrentPanel()))
        ) {
            Filament::auth()->logout();

            $this->throwFailureValidationException();

        }

        session()->regenerate();
        return app(LoginResponse::class);
    }
    protected function getCredentialsFromFormData(array $data): array
    {

        return [
            'phone' => $data['phone'],
            'code' => $data['code'],
        ];
    }
    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.phone' => __('filament-panels::pages/auth/login.messages.failed'),
        ]);
    }

    public function getTitle(): string|Htmlable
    {
        return __('fields.login-title');
    }

    public function getHeading(): string|Htmlable
    {
        return __('fields.login-heading');
    }

    /**
     * @return array<Action | ActionGroup>
     */
    protected function getFormActions(): array
    {
        return [
             $this->getAuthenticateFormAction(),
        ];
    }


    protected function hasFullWidthFormActions(): bool
    {
        return true;
    }
//    public function sendVerificationCode()
//         {
//             $phone = $this->form->getState()['phone'] ?? null;

//             if (!$phone) {
//                 $this->addError('phone', 'شماره تلفن را وارد کنید.');
//                 return;
//             }

//             $user = User::where('phone', $phone)->first();

//             if (!$user) {
//                 $this->addError('phone', 'کاربر یافت نشد. ابتدا ثبت‌نام کنید.');
//                 return;
//             }

//             $verificationCode = rand(1111, 9999);
//             session()->put('code', $verificationCode);

//             $user->code = $verificationCode;
//             $user->save();

//             Notification::make()
//                 ->title('رمز یکبار مصرف ارسال شد: ' . $verificationCode)
//                 ->success()
//                 ->send();

//             // نمایش فیلد کد
//             $this->showCodeField = true;
//         }



}
