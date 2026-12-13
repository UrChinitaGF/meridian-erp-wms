<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class WmsPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('wms')
            ->path('wms')
            ->login()
            ->brandName('FranchiseFlow WMS')
            // Cal.com-derived monochrome design (prototype tokens, plan §3.1):
            // near-black primary accent, Inter for UI, Roboto Mono for numerics.
            ->colors(['primary' => Color::Slate])
            ->font('Inter')
            ->monoFont('Roboto Mono')
            // Prototype WMS has in-app notifications with Read/Unread states;
            // the Laravel equivalent is the database-channel bell (plan §3.2).
            ->databaseNotifications()
            ->discoverResources(in: app_path('Filament/Wms/Resources'), for: 'App\Filament\Wms\Resources')
            ->discoverPages(in: app_path('Filament/Wms/Pages'), for: 'App\Filament\Wms\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Wms/Widgets'), for: 'App\Filament\Wms\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
