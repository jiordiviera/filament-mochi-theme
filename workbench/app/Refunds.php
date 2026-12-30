<?php

declare(strict_types=1);

namespace Workbench\App;

use Filament\Pages\Page;

final class Refunds extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-receipt-refund';

    protected static string|\UnitEnum|null $navigationGroup = 'Finance';
}
