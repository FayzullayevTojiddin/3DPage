<?php

namespace App\Filament\Resources\ProjectResource\Widgets;

use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Str;

class ProjectStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $total = Project::count();
        $active = Project::where('is_active', true)->count();
        $totalViews = Project::sum('views');
        $avgViews = $total > 0 ? round($totalViews / $total) : 0;
        $topProject = Project::orderByDesc('views')->first();

        return [
            Stat::make('Jami loyihalar', $total)
                ->description("Faol: {$active}")
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('primary'),

            Stat::make('Jami ko\'rishlar', number_format($totalViews))
                ->description("O'rtacha: {$avgViews} / loyiha")
                ->descriptionIcon('heroicon-m-eye')
                ->color('success'),

            Stat::make('Eng mashhur', $topProject ? number_format($topProject->views) . ' ko\'rish' : '—')
                ->description($topProject ? Str::limit($topProject->title, 30) : '')
                ->descriptionIcon('heroicon-m-star')
                ->color('warning'),
        ];
    }
}
