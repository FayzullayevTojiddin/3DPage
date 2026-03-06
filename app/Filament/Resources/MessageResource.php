<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MessageResource\Pages;
use App\Models\Message;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MessageResource extends Resource
{
    protected static ?string $model = Message::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-envelope';

    protected static string|\UnitEnum|null $navigationGroup = 'Aloqa';

    protected static ?string $navigationLabel = 'Xabarlar';

    protected static ?string $modelLabel = 'Xabar';

    protected static ?string $pluralModelLabel = 'Xabarlar';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->schema([
                Section::make('Bog\'lanish ma\'lumotlari')
                    ->schema([
                        TextInput::make('full_name')->label('Ism familiya')->disabled()->prefixIcon('heroicon-o-user'),
                        TextInput::make('email')->label('Email')->disabled()->prefixIcon('heroicon-o-envelope'),
                        TextInput::make('phone')->label('Telefon')->disabled()->prefixIcon('heroicon-o-phone'),
                    ])->columns(1),

                Section::make('Xabar tafsilotlari')
                    ->schema([
                        TextInput::make('message_title')->label('Xabar mavzusi')->disabled()->prefixIcon('heroicon-o-chat-bubble-left-right'),
                        Textarea::make('message')->label('Xabar matni')->disabled()->rows(5),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('full_name')->label('Ism familiya')->searchable()->sortable()->alignCenter(),
                TextColumn::make('message_title')->label('Xabar mavzusi')->searchable()->sortable()->alignCenter(),
                TextColumn::make('status')->label('Holat')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'warning',
                        'read' => 'success',
                        'replied' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'new' => 'Yangi',
                        'read' => 'O\'qilgan',
                        'replied' => 'Javob berilgan',
                        default => $state,
                    })
                    ->alignCenter(),
                TextColumn::make('created_at')->label('Sana')->dateTime('d.m.Y H:i')->sortable()->alignCenter(),
            ])
            ->actions([
                ViewAction::make()->iconButton(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMessages::route('/'),
            'view' => Pages\ViewMessage::route('/{record}'),
        ];
    }
}
