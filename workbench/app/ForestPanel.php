<?php

declare(strict_types=1);

namespace Workbench\App;

use Jiordiviera\FilamentSoftTheme\Preset;

final class ForestPanel extends DemoPanel
{
    protected function preset(): Preset
    {
        return Preset::Forest;
    }
}
