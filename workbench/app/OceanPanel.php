<?php

declare(strict_types=1);

namespace Workbench\App;

use Jiordiviera\FilamentSoftTheme\Preset;

final class OceanPanel extends DemoPanel
{
    protected function preset(): Preset
    {
        return Preset::Ocean;
    }
}
