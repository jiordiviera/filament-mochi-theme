<?php

declare(strict_types=1);

namespace Jiordiviera\FilamentSoftTheme;

/** How much room rows, cards and fields take. The value multiplies every spacing of the theme. */
enum Density: string
{
    case Compact = '1';
    case Cozy = '1.35';
    case Comfortable = '1.75';
}
