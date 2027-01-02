<?php

namespace App\Providers\Filament;

use App\Filament\Siluar\Widgets\SiluarWelcomeWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class SiluarPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('siluar')
            ->path('siluar-admin')
            ->brandName('SILUAR — Litbang Pemas UNISLA')
            ->brandLogo(fn () => asset('img/logo litbang pemas.png'))
            ->darkModeBrandLogo(fn () => asset('img/logo litbang pemas.png'))
            ->brandLogoHeight('2.75rem')
            ->favicon(fn () => asset('img/logounisla.png'))
            ->homeUrl('/siluar-admin')
            ->login()
            ->colors([
                'primary' => Color::Emerald,
                'accent' => Color::Amber,
                'secondary' => Color::Amber,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'danger' => Color::Rose,
                'info' => Color::Sky,
                'gray' => Color::Slate,
            ])
            ->font('Plus Jakarta Sans')
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('17.5rem')
            ->collapsedSidebarWidth('4.5rem')
            ->navigationGroups([
                NavigationGroup::make('Menu Utama')->icon('heroicon-o-squares-2x2'),
                NavigationGroup::make('Dokumen')->icon('heroicon-o-document-text'),
                NavigationGroup::make('Administrasi')->icon('heroicon-o-cog-6-tooth'),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => view('filament.custom-styles'),
            )
            ->renderHook(
                PanelsRenderHook::TOPBAR_START,
                fn () => view('filament.siluar.topbar'),
            )
            ->renderHook(
                PanelsRenderHook::PAGE_START,
                fn () => view('filament.siluar.readonly-banner'),
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE,
                fn () => view('filament.custom-login-header'),
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn () => view('filament.custom-login-footer'),
            )
            ->renderHook(
                PanelsRenderHook::FOOTER,
                fn () => view('filament.custom-footer'),
            )
            ->discoverResources(in: app_path('Filament/Siluar/Resources'), for: 'App\\Filament\\Siluar\\Resources')
            ->discoverPages(in: app_path('Filament/Siluar/Pages'), for: 'App\\Filament\\Siluar\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Siluar/Widgets'), for: 'App\\Filament\\Siluar\\Widgets')
            ->widgets([
                SiluarWelcomeWidget::class,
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
