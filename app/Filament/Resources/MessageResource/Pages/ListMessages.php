<?php

namespace App\Filament\Resources\MessageResource\Pages;

use App\Filament\Resources\MessageResource;
use App\Filament\Resources\MessageResource\Widgets\MessageStatsOverview;
use Filament\Resources\Pages\ListRecords;

class ListMessages extends ListRecords
{
    protected static string $resource = MessageResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            MessageStatsOverview::class,
        ];
    }
}
