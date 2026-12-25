<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Filament\Pages\Dashboard;
use App\Filament\Support\Brand;
use App\Filament\Support\EmptyState;
use App\Models\User;
use App\Support\Edition;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\View\PanelsRenderHook;
use Illuminate\Auth\Events\Login as LoginEvent;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->spa()
            ->login(Login::class)
            ->passwordReset()
            ->profile(isSimple: false)
            ->multiFactorAuthentication([
                AppAuthentication::make()->recoverable(),
            ])
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->brandName('Arus Admin')
            ->brandLogo(fn () => view('filament.components.brand-logo'))
            ->brandLogoHeight('2.1rem')
            ->favicon(asset('images/admin/favicon.svg'))
            ->colors(Brand::colors())
            ->font('Instrument Sans Variable', provider: LocalFontProvider::class)
            ->serifFont('Bricolage Grotesque Variable', provider: LocalFontProvider::class)
            ->monoFont('Martian Mono Variable', provider: LocalFontProvider::class)
            ->maxContentWidth(Width::Full)
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('17rem')
            // Grup navigasi selalu terbuka: tanpa tombol chevron di setiap label grup.
            ->collapsibleNavigationGroups(false)
            ->unsavedChangesAlerts()
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->globalSearch()
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->globalSearchFieldKeyBindingSuffix()
            ->globalSearchDebounce('350ms')
            ->navigationGroups([
                NavigationGroup::make(__('Dasbor')),
                NavigationGroup::make('CRM'),
                NavigationGroup::make(__('Konten')),
                NavigationGroup::make('Media'),
                NavigationGroup::make(__('Karier')),
                NavigationGroup::make(__('Pengaturan')),
                NavigationGroup::make(__('Sistem')),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([])
            ->plugins([
                FilamentShieldPlugin::make()
                    ->navigationGroup(__('Pengaturan'))
                    ->navigationLabel(__('Peran & Izin'))
                    ->navigationIcon(Heroicon::OutlinedShieldCheck)
                    ->activeNavigationIcon(Heroicon::ShieldCheck)
                    ->modelLabel(__('Peran'))
                    ->pluralModelLabel(Edition::pick('Peran', 'Roles'))
                    ->navigationSort(20),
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
            ->renderHook(PanelsRenderHook::SCRIPTS_AFTER, fn (): string => Blade::render("@vite('resources/js/filament/kanban.ts')"))
            ->renderHook(PanelsRenderHook::USER_MENU_BEFORE, fn (): string => Blade::render('<a href="{{ url(\'/\') }}" target="_blank" rel="noopener" class="ar-visit-site"><x-filament::icon icon="heroicon-o-arrow-top-right-on-square" class="h-4 w-4" /><span>{{ __(\'Lihat situs\') }}</span></a>'))
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

    public function boot(): void
    {
        // Catat waktu login terakhir pengguna panel.
        Event::listen(LoginEvent::class, function (LoginEvent $event): void {
            if ($event->user instanceof User) {
                $event->user->forceFill(['last_login_at' => now()])->saveQuietly();
            }
        });

        // Ilustrasi kosong bermerek untuk seluruh tabel.
        Table::configureUsing(function (Table $table): void {
            $table
                ->emptyStateIcon(EmptyState::illustration())
                ->emptyStateHeading(__('Belum ada data'))
                ->emptyStateDescription(__('Data yang Anda tambahkan akan tampil di sini.'))
                ->striped(false)
                ->paginationPageOptions([10, 25, 50, 100])
                ->defaultPaginationPageOption(25);
        });
    }
}
