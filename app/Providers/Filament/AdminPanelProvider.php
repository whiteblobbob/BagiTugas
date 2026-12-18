<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\ActiveProjectsOverview;
use App\Filament\Widgets\IncomeMonthlyChart;
use App\Filament\Widgets\IncomeOverview;
use App\Filament\Widgets\ProjectMonthlyChart;
use App\Filament\Widgets\TasksToDo;
use App\Filament\Widgets\TasksToDoOverview;
use App\Filament\Widgets\UniqueClientsOverview;
use App\Filament\Widgets\UpcomingProjects;
use Filafly\Icons\Lucide\LucideIcons;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\BasePage;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function boot(): void
    {
        BasePage::alignFormActionsEnd();

        FilamentView::registerRenderHook(
            PanelsRenderHook::STYLES_AFTER,
            fn (): HtmlString => new HtmlString('<link rel="stylesheet" href="'.e(asset('css/bagitugas.css')).'" data-navigate-track />'),
        );
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->plugin(LucideIcons::make())
            ->font('Plus Jakarta Sans')
            ->id('admin')
            ->path('/')
            ->brandName('BagiTugas')
            ->login()
            ->colors([
                'primary' => Color::hex('#3B82F6'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            // ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                ActiveProjectsOverview::class,
                IncomeOverview::class,
                UniqueClientsOverview::class,
                TasksToDoOverview::class,
                ProjectMonthlyChart::class,
                IncomeMonthlyChart::class,
                UpcomingProjects::class,
                TasksToDo::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
