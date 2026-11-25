<?php

namespace App\Providers\Filament;

use Filament\Panel;
use Filament\PanelProvider;
use Filament\Pages\Dashboard;
use App\Enums\NavigationGroup;
use Filament\Support\Assets\Css;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
// use App\Filament\Pages\Auth\LoginPage;
use App\Filament\Pages\Auth\LoginPage;
use Filament\Widgets\FilamentInfoWidget;
use Filament\Http\Middleware\Authenticate;
use Resma\FilamentAwinTheme\FilamentAwinTheme;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Filament\Http\Middleware\AuthenticateSession;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Nagi\FilamentAbyssTheme\FilamentAbyssThemePlugin;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Filament\Navigation\NavigationGroup as FilamentNavigationGroup;
use Althinect\FilamentSpatieRolesPermissions\FilamentSpatieRolesPermissionsPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(LoginPage::class)
            // ->login()
            ->registration()
            ->colors([
                'primary' => '#bfe2a8',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->plugins([
                 FilamentSpatieRolesPermissionsPlugin::make()
                // FilamentAwinTheme::make(),
                // FilamentAbyssThemePlugin::make(),
            ])
            // ->viteTheme('resources/css/filament/admin/theme.css')
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('18rem')
             ->navigationGroups([
            FilamentNavigationGroup::make()
                ->label(NavigationGroup::Services->getLabel())
                ->icon(NavigationGroup::Services->getIcon())
                ->collapsed(false),


            FilamentNavigationGroup::make()
                ->label(NavigationGroup::SupplyAndDemand->getLabel())
                ->icon(NavigationGroup::SupplyAndDemand->getIcon()),

            FilamentNavigationGroup::make()
                ->label(NavigationGroup::InvestmentOpportunities->getLabel())
                ->icon(NavigationGroup::InvestmentOpportunities->getIcon()),

            FilamentNavigationGroup::make()
                ->label(NavigationGroup::Users->getLabel())
                ->icon(NavigationGroup::Users->getIcon()),

            FilamentNavigationGroup::make()
                ->label(NavigationGroup::Messenger->getLabel())
                ->icon(NavigationGroup::Messenger->getIcon()),

            FilamentNavigationGroup::make()
                ->label(NavigationGroup::Setting->getLabel())
                ->icon(NavigationGroup::Setting->getIcon()),
        ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->assets([
                Css::make('my-styles', url('css/app/my-styles.css')),
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
