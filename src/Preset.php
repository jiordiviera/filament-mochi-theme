<?php

declare(strict_types=1);

namespace Jiordiviera\FilamentSoftTheme;

use Filament\Support\Colors\Color;

/** Ready-made palettes. Set `primary()` or `gray()` after `preset()` to change one of the two. */
enum Preset
{
    /** Amber on warm grey. */
    case Honey;

    /** Blue on cool grey. */
    case Ocean;

    /** Green on neutral grey. */
    case Forest;

    /** Black and white. */
    case Mono;

    /** @return array{primary: array<int, string>, gray: array<int, string>} */
    public function colors(): array
    {
        return match ($this) {
            self::Honey => ['primary' => Color::Amber, 'gray' => Color::Stone],
            self::Ocean => ['primary' => Color::Sky, 'gray' => Color::Slate],
            self::Forest => ['primary' => Color::Emerald, 'gray' => Color::Stone],
            self::Mono => ['primary' => Color::Neutral, 'gray' => Color::Neutral],
        };
    }

    /**
     * Single colours of the light mode, over the ones drawn from the palette.
     *
     * @return array<string, string>
     */
    public function light(): array
    {
        return match ($this) {
            self::Honey => ['ground' => 'color-mix(in oklab, var(--primary-50) 55%, var(--gray-50))'],
            default => [],
        };
    }
}
