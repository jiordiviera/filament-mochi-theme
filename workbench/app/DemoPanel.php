<?php

declare(strict_types=1);

namespace Workbench\App;

use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Enums\Width;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Jiordiviera\FilamentSoftTheme\Density;
use Jiordiviera\FilamentSoftTheme\Preset;
use Jiordiviera\FilamentSoftTheme\SoftThemePlugin;

/** A panel with made-up data, one per preset: /honey, /ocean, /forest and /mono. */
abstract class DemoPanel extends PanelProvider
{
    abstract protected function preset(): Preset;

    protected function density(): Density
    {
        return Density::Compact;
    }

    public function panel(Panel $panel): Panel
    {
        $id = strtolower($this->preset()->name);

        return $panel
            ->id($id)
            ->path($id)
            ->brandName('Acme')
            ->sidebarWidth('15rem')
            ->maxContentWidth(Width::Full)
            ->pages([Orders::class, Customers::class, Products::class, Refunds::class, Settings::class])
            ->middleware([EncryptCookies::class, StartSession::class, ShareErrorsFromSession::class, ActAsDemoUser::class])
            ->plugin(
                SoftThemePlugin::make()
                    ->preset($this->preset())
                    ->fonts(body: 'Inter', heading: 'Sora', mono: 'JetBrains Mono')
                    ->density($this->density())
                    ->withoutTopbar(),
            );
    }
}
