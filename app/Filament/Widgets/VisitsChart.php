<?php

namespace App\Filament\Widgets;

use App\Models\Visit;
use Filament\Widgets\ChartWidget;

class VisitsChart extends ChartWidget
{
    protected ?string $heading = 'Tashriflar (oxirgi 14 kun)';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '220px';

    protected function getData(): array
    {
        $labels = [];
        $visits = [];
        $uniqueVisitors = [];

        for ($i = 13; $i >= 0; $i--) {
            $day = now()->subDays($i)->startOfDay();
            $nextDay = $day->copy()->addDay();

            $labels[] = $day->format('d.m');

            $visits[] = Visit::where('visited_at', '>=', $day)
                ->where('visited_at', '<', $nextDay)
                ->count();

            $uniqueVisitors[] = Visit::where('visited_at', '>=', $day)
                ->where('visited_at', '<', $nextDay)
                ->distinct('ip')
                ->count('ip');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Barcha tashriflar',
                    'data' => $visits,
                    'borderColor' => '#3c5f90',
                    'backgroundColor' => 'rgba(60, 95, 144, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Unikal tashrifchilar',
                    'data' => $uniqueVisitors,
                    'borderColor' => '#5a9ea8',
                    'backgroundColor' => 'rgba(90, 158, 168, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
