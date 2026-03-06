<?php

namespace App\Filament\Resources\PostResource\Widgets;

use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Str;

class PostStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $total = Post::count();
        $active = Post::where('is_active', true)->count();
        $totalViews = Post::sum('views');
        $avgViews = $total > 0 ? round($totalViews / $total) : 0;
        $topPost = Post::orderByDesc('views')->first();

        return [
            Stat::make('Jami maqolalar', $total)
                ->description("Faol: {$active}")
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),

            Stat::make('Jami ko\'rishlar', number_format($totalViews))
                ->description("O'rtacha: {$avgViews} / maqola")
                ->descriptionIcon('heroicon-m-eye')
                ->color('success'),

            Stat::make('Eng mashhur', $topPost ? number_format($topPost->views) . ' ko\'rish' : '—')
                ->description($topPost ? Str::limit($topPost->title, 30) : '')
                ->descriptionIcon('heroicon-m-star')
                ->color('warning'),
        ];
    }
}
