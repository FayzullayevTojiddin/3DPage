<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\HtmlString;

class TopContentWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected function getTableHeading(): string|\Illuminate\Contracts\Support\Htmlable|null
    {
        return new HtmlString('<div style="text-align:center;width:100%">Eng ko\'p ko\'rilgan maqolalar</div>');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Post::query()->where('is_active', true)->orderByDesc('views')
            )
            ->columns([
                TextColumn::make('title')->label('Maqola nomi')->limit(40)->alignCenter(),
                TextColumn::make('views')->label('Ko\'rishlar')
                    ->sortable()
                    ->badge()
                    ->color('primary')
                    ->alignCenter(),
            ])
            ->paginated(false);
    }
}
