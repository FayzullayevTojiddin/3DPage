<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\HtmlString;

class TopProjectsWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 1;

    protected function getTableHeading(): string|\Illuminate\Contracts\Support\Htmlable|null
    {
        return new HtmlString('<div style="text-align:center;width:100%">Eng ko\'p ko\'rilgan loyihalar</div>');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Project::query()->where('is_active', true)->orderByDesc('views')
            )
            ->columns([
                TextColumn::make('title')->label('Loyiha nomi')->limit(40)->alignCenter(),
                TextColumn::make('views')->label('Ko\'rishlar')
                    ->sortable()
                    ->badge()
                    ->color('success')
                    ->alignCenter(),
            ])
            ->paginated(false);
    }
}
