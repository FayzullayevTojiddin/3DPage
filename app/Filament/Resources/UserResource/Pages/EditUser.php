<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Hash;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('changePassword')
                ->label('Parolni o\'zgartirish')
                ->icon('heroicon-o-key')
                ->color('warning')
                ->modalHeading('Parolni o\'zgartirish')
                ->modalSubmitActionLabel('Saqlash')
                ->modalCancelActionLabel('Bekor qilish')
                ->form([
                    TextInput::make('new_password')
                        ->label('Yangi parol')
                        ->password()
                        ->required()
                        ->minLength(6)
                        ->maxLength(255),
                    TextInput::make('new_password_confirmation')
                        ->label('Parolni qayta kiriting')
                        ->password()
                        ->required()
                        ->same('new_password')
                        ->maxLength(255),
                ])
                ->action(function (array $data) {
                    $this->record->update([
                        'password' => Hash::make($data['new_password']),
                    ]);

                    \Filament\Notifications\Notification::make()
                        ->title('Parol muvaffaqiyatli o\'zgartirildi')
                        ->success()
                        ->send();
                }),
            Actions\Action::make('toggleActive')
                ->label(fn () => $this->record->is_active ? 'Bloklash' : 'Faollashtirish')
                ->icon(fn () => $this->record->is_active ? 'heroicon-o-lock-closed' : 'heroicon-o-lock-open')
                ->color(fn () => $this->record->is_active ? 'danger' : 'success')
                ->requiresConfirmation()
                ->modalHeading(fn () => $this->record->is_active ? 'Foydalanuvchini bloklash' : 'Foydalanuvchini faollashtirish')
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
