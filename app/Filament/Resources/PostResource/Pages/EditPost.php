<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('toggleActive')
                ->label(fn () => $this->record->is_active ? 'Bloklash' : 'Faollashtirish')
                ->icon(fn () => $this->record->is_active ? 'heroicon-o-lock-closed' : 'heroicon-o-lock-open')
                ->color(fn () => $this->record->is_active ? 'warning' : 'success')
                ->requiresConfirmation()
                ->modalHeading(fn () => $this->record->is_active ? 'Maqolani bloklash' : 'Maqolani faollashtirish')
                ->modalDescription(fn () => $this->record->is_active
                    ? 'Ushbu maqola saytda ko\'rinmay qoladi. Davom etasizmi?'
                    : 'Ushbu maqola saytda ko\'rinadi. Davom etasizmi?')
                ->modalSubmitActionLabel('Ha')
                ->modalCancelActionLabel('Bekor qilish')
                ->action(function () {
                    $this->record->update(['is_active' => !$this->record->is_active]);
                    $this->refreshFormData(['is_active']);
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
