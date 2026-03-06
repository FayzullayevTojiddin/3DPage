<?php

namespace App\Filament\Resources\MessageResource\Pages;

use App\Filament\Resources\MessageResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewMessage extends ViewRecord
{
    protected static string $resource = MessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('markAsRead')
                ->label('O\'qilgan deb belgilash')
                ->icon('heroicon-o-eye')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Tasdiqlash')
                ->modalDescription('Ushbu xabarni o\'qilgan deb belgilashni xohlaysizmi?')
                ->modalSubmitActionLabel('Ha, belgilash')
                ->modalCancelActionLabel('Bekor qilish')
                ->visible(fn () => $this->record->status === 'new')
                ->action(function () {
                    $this->record->update([
                        'viewed_at' => now(),
                        'status' => 'read',
                    ]);

                    $this->refreshFormData(['status', 'viewed_at']);
                }),
        ];
    }
}
