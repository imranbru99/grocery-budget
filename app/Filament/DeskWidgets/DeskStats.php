<?php

namespace App\Filament\DeskWidgets;

use App\Models\GroceryWeek;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Groceries', (string) GroceryWeek::query()->count())
                ->description('Basketcap records')
                ->color('primary'),
        ];
    }
}
