<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Filament\Resources\ProjectResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProject extends EditRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('toggleActive')
                ->label(fn () => $this->record->is_active ? 'Bloklash' : 'Faollashtirish')
                ->icon(fn () => $this->record->is_active ? 'heroicon-o-lock-closed' : 'heroicon-o-lock-open')
                ->color(fn () => $this->record->is_active ? 'warning' : 'success')
                ->requiresConfirmation()
                ->modalHeading(fn () => $this->record->is_active ? 'Loyihani bloklash' : 'Loyihani faollashtirish')
                ->modalDescription(fn () => $this->record->is_active
                    ? 'Ushbu loyiha saytda ko\'rinmay qoladi. Davom etasizmi?'
                    : 'Ushbu loyiha saytda ko\'rinadi. Davom etasizmi?')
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
