<?php

declare(strict_types=1);

namespace Workbench\App;

use Filament\Pages\Page;

final class Customers extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|\UnitEnum|null $navigationGroup = 'Shop';
}
