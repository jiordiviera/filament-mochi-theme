<?php

declare(strict_types=1);

namespace Workbench\App;

use Filament\Panel;
use Jiordiviera\FilamentSoftTheme\Preset;

final class HoneyPanel extends DemoPanel
{
    protected function preset(): Preset
    {
        return Preset::Honey;
    }

    public function panel(Panel $panel): Panel
    {
        return parent::panel($panel)->default();
    }
}
