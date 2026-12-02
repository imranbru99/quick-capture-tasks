<?php

namespace App\Filament\DeskWidgets;

use App\Models\CaptureNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Inbox', (string) CaptureNote::query()->count())
                ->description('Inboxdrop records')
                ->color('primary'),
        ];
    }
}
