<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-briefcase';

    protected static string|\UnitEnum|null $navigationGroup = 'Portfolio';

    protected static ?string $navigationLabel = 'Loyihalar';

    protected static ?string $modelLabel = 'Loyiha';

    protected static ?string $pluralModelLabel = 'Loyihalar';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(4)
            ->schema([
                // Chap: ma'lumotlar (2 ustun)
                Section::make('Ma\'lumotlar')
                    ->columnSpan(2)
                    ->columns(1)
                    ->schema([
                        TextInput::make('title')->label('Sarlavha')->required()->maxLength(255),
                        Textarea::make('short_description')->label('Qisqa tavsif')->maxLength(500)->rows(3),
                    ]),

                // O'ng: asosiy rasm (2 ustun)
                Section::make('Asosiy rasm')
                    ->columnSpan(2)
                    ->schema([
                        FileUpload::make('image')
                            ->label('')
                            ->disk('public')
                            ->directory('projects')
                            ->image()
                            ->imageEditor(),
                    ]),

                // Pastda chap: tavsif (3 ustun)
                Section::make('Loyiha tavsifi')
                    ->columnSpan(3)
                    ->schema([
                        RichEditor::make('description')->label('')->columnSpanFull(),
                    ]),

                // Pastda o'ng: galereya (1 ustun)
                Section::make('Galereya')
                    ->columnSpan(1)
                    ->schema([
                        FileUpload::make('photos')
                            ->label('')
                            ->multiple()
                            ->disk('public')
                            ->directory('projects/photos')
                            ->image()
                            ->reorderable()
                            ->appendFiles(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Sarlavha')->searchable()->sortable()->alignCenter(),
                TextColumn::make('views')->label('Ko\'rishlar')->sortable()->badge()->color('gray')->alignCenter(),
                IconColumn::make('is_active')->label('Faol')->boolean()->alignCenter(),
                TextColumn::make('created_at')->label('Sana')->dateTime('d.m.Y')->sortable()->alignCenter(),
            ])
            ->actions([
                EditAction::make()->iconButton(),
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
