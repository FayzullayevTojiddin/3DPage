<?php

namespace App\Filament\Resources\MessageResource\Widgets;

use App\Models\Message;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MessageStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $total = Message::count();
        $new = Message::where('status', 'new')->count();
        $read = Message::where('status', 'read')->count();
        $replied = Message::where('status', 'replied')->count();

        $todayCount = Message::whereDate('created_at', today())->count();
        $weekCount = Message::where('created_at', '>=', now()->startOfWeek())->count();

        return [
            Stat::make('Jami xabarlar', $total)
                ->description("Bugun: {$todayCount} | Haftalik: {$weekCount}")
                ->descriptionIcon('heroicon-m-envelope')
                ->color('primary'),

            Stat::make('Yangi xabarlar', $new)
                ->description('Javob kutmoqda')
                ->descriptionIcon('heroicon-m-bell-alert')
                ->color('warning'),

            Stat::make('O\'qilgan', $read)
                ->description('Ko\'rib chiqilgan')
                ->descriptionIcon('heroicon-m-eye')
                ->color('success'),

            Stat::make('Javob berilgan', $replied)
                ->description('Yakunlangan')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('info'),
        ];
    }
}
