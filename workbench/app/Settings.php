<?php

declare(strict_types=1);

namespace Workbench\App;

use Filament\Pages\Page;

final class Settings extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|\UnitEnum|null $navigationGroup = 'Finance';
}
