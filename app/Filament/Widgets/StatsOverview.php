<?php

namespace App\Filament\Widgets;

use App\Models\Message;
use App\Models\Post;
use App\Models\Project;
use App\Models\Visit;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|array|null $columns = 5;

    protected function getStats(): array
    {
        $today = now()->startOfDay();
        $thisWeek = now()->startOfWeek();
        $thisMonth = now()->startOfMonth();

        // Visits
        $totalVisits = Visit::count();
        $todayVisits = Visit::where('visited_at', '>=', $today)->count();
        $weekVisits = Visit::where('visited_at', '>=', $thisWeek)->count();

        // Unique visitors (by IP)
        $uniqueVisitors = Visit::distinct('ip')->count('ip');
        $todayUnique = Visit::where('visited_at', '>=', $today)->distinct('ip')->count('ip');

        // Messages
        $totalMessages = Message::count();
        $newMessages = Message::where('status', 'new')->count();

        // Views
        $totalPostViews = Post::sum('views');
        $totalProjectViews = Project::sum('views');

        // Weekly visit chart data (last 7 days)
        $visitChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i)->startOfDay();
            $visitChart[] = Visit::where('visited_at', '>=', $day)
                ->where('visited_at', '<', $day->copy()->addDay())
                ->count();
        }

        return [
            Stat::make('Bugungi tashriflar', $todayVisits)
                ->description("Jami: {$totalVisits} | Haftalik: {$weekVisits}")
                ->descriptionIcon('heroicon-m-eye')
                ->color('primary')
                ->chart($visitChart),

            Stat::make('Unikal tashrifchilar', $uniqueVisitors)
                ->description("Bugun: {$todayUnique} ta yangi")
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            Stat::make('Xabarlar', $totalMessages)
                ->description($newMessages > 0 ? "{$newMessages} ta yangi xabar" : 'Barcha xabarlar o\'qilgan')
                ->descriptionIcon($newMessages > 0 ? 'heroicon-m-envelope' : 'heroicon-m-check-circle')
                ->color($newMessages > 0 ? 'warning' : 'success'),

            Stat::make('Blog ko\'rishlar', number_format($totalPostViews))
                ->description(Post::where('is_active', true)->count() . ' ta maqola')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),

            Stat::make('Portfolio ko\'rishlar', number_format($totalProjectViews))
                ->description(Project::where('is_active', true)->count() . ' ta loyiha')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('info'),
        ];
    }
}
