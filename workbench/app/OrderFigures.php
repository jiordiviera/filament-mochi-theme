<?php

declare(strict_types=1);

namespace Workbench\App;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

final class OrderFigures extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        return [
            Stat::make('Revenue', '$48,250')->description('12% more than last month')->color('success')->chart([12, 15, 14, 19, 22, 21, 27, 31]),
            Stat::make('Orders', '1,284')->description('86 this week')->color('primary')->chart([30, 34, 31, 40, 38, 45, 47, 52]),
            Stat::make('Customers', '932')->description('24 new')->color('info')->chart([8, 9, 12, 11, 14, 15, 18, 20]),
            Stat::make('Refunds', '9')->description('3 to review')->color('danger')->chart([4, 3, 5, 2, 3, 2, 3, 1]),
        ];
    }
}
