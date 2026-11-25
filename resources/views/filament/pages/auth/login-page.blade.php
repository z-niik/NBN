<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود به پنل مدیریت</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@100;400;700&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Vazirmatn', sans-serif; }
        body { background: #f3f4f6; }
        .input-field {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 0.75rem;
            font-size: 1rem;
            transition: all 0.3s;
        }
        .input-field:focus { border-color: #667eea; outline: none; }
        .btn {
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        .login-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: rgb(255, 252, 252);
            padding: 0.75rem 1rem;
            width: 100%;
        }
        .fi-width-lg{
            max-width: 100% !important;
            width: 100% !important;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-xl p-8">
        <div class="grid md:grid-cols-2 gap-8">
            <div>
                <div class="text-center mb-8">
                    <h1 class="text-2xl font-bold mb-2">ورود به پنل مدیریت</h1>
                    <p class="text-gray-600">خوش آمدید! لطفا وارد شوید</p>
                </div>

                  {{--  <x-filament-panels::form id="form" wire:submit="authenticate">  --}}
<x-filament-panels::page.simple>

 <div class="w-full max-w-4xl bg-white rounded-2xl shadow-xl p-8">
   {{ $this->form }}

 </div>
   <x-filament-panels::form id="form" wire:submit="authenticate">
        {{ $this->form }}

        <x-filament-panels::form.actions
            :actions="$this->getCachedFormActions()"
            :full-width="$this->hasFullWidthFormActions()"
        />
    </x-filament-panels::form>
    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE, scopes: $this->getRenderHookScopes()) }}


</x-filament-panels::page.simple>

                        {{--  <x-filament-panels::form.actions
                            :actions="$this->getCachedFormActions()"
                            :full-width="$this->hasFullWidthFormActions()"
                        />
                    </x-filament-panels::form>  --}}

            {{--  <x-filament-panels::page.simple>
                <form wire:submit.prevent="authenticate">
                    {{ $this->form }}
                         @if($showCodeField)
                        <button type="submit" class="btn login-btn mt-4 w-full">
                            ورود
                        </button>
                    @endif

                        <button type="button" wire:click="sendVerificationCode"
                            class="btn login-btn mt-2 w-full">
                        دریافت رمز یکبار مصرف
                        </button>

                    @if($showCodeField)
                        <button type="submit" class="btn login-btn mt-4 w-full">
                            ورود
                        </button>
                    @endif
                </form>
            </x-filament-panels::page.simple>  --}}

            </div>

            <div class="hidden md:flex items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl p-6">
                <img src="https://cdn-icons-png.flaticon.com/512/295/295128.png" alt="Login" class="w-3/4">
            </div>
        </div>
    </div>
</body>
</html>
