<?php

declare(strict_types=1);

namespace Workbench\App;

use Filament\Pages\Page;

final class Products extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cube';

    protected static string|\UnitEnum|null $navigationGroup = 'Shop';
}
