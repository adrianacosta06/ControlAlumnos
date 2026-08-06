<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString; // 👈 IMPORTANTE: Añadimos esto para que acepte HTML limpio

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            
            // 🏢 1. Renderizamos la imagen y el texto usando HtmlString de manera oficial
            ->brandName(new HtmlString('
                <div class="flex items-center gap-3">
                    <img src="'.asset('images/secedu.png').'" alt="Logo SE" style="height: 4rem; width: auto; object-fit: contain;">
                    <span style="font-size: 1.2rem; font-weight: 700; line-height: 1.2; color: #111827; white-space: normal; max-width: 450px;">
                        Preparatoria Abierta Zacatecas
                    </span>
                </div>
            '))
            
            // 🖼️ 2. Mantiene la configuración estética para el Login
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE,
                fn (): string => Blade::render('
                    <div class="flex justify-center mb-6 custom-login-logo-wrapper">
                        <img src="'.asset('images/paz.png').'" alt="Logo" class="h-24 w-auto object-contain">
                    </div>

                    <style>
                        /* Estilos para limpiar el fondo de la pantalla de login */
                        html, body, .fi-layout, .fi-simple-layout, main, section {
                            background-image: none !important;
                            background-color: #f9fafb !important;
                        }

                        /* Ocultamos por completo el texto original de "Laravel / Sign in" de Filament en el Login */
                        .fi-simple-header-heading, 
                        .fi-simple-layout a, 
                        .fi-simple-header {
                            display: none !important;
                        }

                        /* Diseño limpio de la tarjeta blanca */
                        .fi-simple-main-ctn {
                            background-color: #ffffff !important;
                            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
                            border-radius: 1.25rem !important;
                            border: 1px solid #e5e7eb !important;
                        }

                        .fi-simple-main-ctn form {
                            background-color: transparent !important;
                            box-shadow: none !important;
                            padding: 0 !important;
                        }

                        .dark body, .dark .fi-simple-layout {
                            background-color: #09090b !important;
                        }
                        .dark .fi-simple-main-ctn {
                            background-color: #18181b !important;
                            border-color: #27272a !important;
                        }
                        
                        /* Ajuste menor para el texto de la barra lateral en modo oscuro */
                        .dark .fi-sidebar-header span {
                            color: #ffffff !important;
                        }
                    </style>
                '),
            )
            // 🌟 3. Configuración del color Azul Institucional (#0b2347)
            ->colors([
                'primary' => [
                    50 => '239, 246, 255',
                    100 => '219, 234, 254',
                    200 => '191, 219, 254',
                    300 => '147, 197, 253',
                    400 => '96, 165, 250',
                    500 => '59, 130, 246',
                    600 => '11, 35, 71',    // 👈 Color clave activo del menú y botones principales
                    700 => '29, 78, 216',
                    800 => '30, 64, 175',
                    900 => '30, 58, 138',
                    950 => '23, 37, 84',
                ],
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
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