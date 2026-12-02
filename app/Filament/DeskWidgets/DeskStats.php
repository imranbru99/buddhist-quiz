<?php

namespace App\Filament\DeskWidgets;

use App\Models\DharmaQuizCard;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Quiz', (string) DharmaQuizCard::query()->count())
                ->description('Dharmaquizzen')
                ->color('primary'),
            Stat::make('Circle', (string) CircleMember::query()->count())
                ->description('Buddhism')
                ->color('success'),
        ];
    }
}
