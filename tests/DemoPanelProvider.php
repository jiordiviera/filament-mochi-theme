<?php

declare(strict_types=1);

namespace Jiordiviera\FilamentSoftTheme\Tests;

use Filament\Panel;
use Filament\PanelProvider;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Jiordiviera\FilamentSoftTheme\Density;
use Jiordiviera\FilamentSoftTheme\Preset;
use Jiordiviera\FilamentSoftTheme\SoftThemePlugin;

final class DemoPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->middleware([StartSession::class, ShareErrorsFromSession::class])
            ->plugin(
                SoftThemePlugin::make()
                    ->preset(Preset::Honey)
                    ->density(Density::Cozy)
                    ->fonts(body: 'Inter', heading: 'Sora')
                    ->dark(['card' => '#101010']),
            );
    }
}
