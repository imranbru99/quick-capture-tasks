<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CaptureNoteResource\Pages;
use App\Models\CaptureNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CaptureNoteResource extends Resource
{
    protected static ?string $model = CaptureNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox';

    protected static ?string $navigationLabel = 'Inbox';

    protected static ?string $modelLabel = 'Quick Capture Tasks';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('raw')->label('Raw phrase')->required()->maxLength(180),
                Forms\Components\Select::make('source')->label('Source')->options(['voice' => 'Voice', 'typing' => 'Typing', 'forward' => 'Forward'])->required(),
                Forms\Components\Toggle::make('processed')->label('Processed'),
                Forms\Components\Textarea::make('sort_note')->label('Where it went')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('raw')->label('Raw phrase')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source')->label('Source')->badge()->searchable(),
                Tables\Columns\IconColumn::make('processed')->label('Processed')->boolean(),
                Tables\Columns\TextColumn::make('sort_note')->label('Where it went')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
