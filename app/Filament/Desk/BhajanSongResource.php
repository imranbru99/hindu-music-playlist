<?php

namespace App\Filament\Desk;

use App\Filament\Desk\BhajanSongResource\Pages;
use App\Models\BhajanSong;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BhajanSongResource extends Resource
{
    protected static ?string $model = BhajanSong::class;

    protected static ?string $navigationIcon = 'heroicon-o-musical-note';

    protected static ?string $navigationLabel = 'Bhajans';

    protected static ?string $modelLabel = 'Hindu Music Playlist';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('song_title')->label('Song')->required()->maxLength(180),
                Forms\Components\DatePicker::make('evening_on')->label('Evening'),
                Forms\Components\TextInput::make('raga_name')->label('Raga')->required()->maxLength(180),
                Forms\Components\TextInput::make('leader_name')->label('Leader')->required()->maxLength(180),
                Forms\Components\TextInput::make('order_no')->label('Order')->numeric(),
                Forms\Components\Toggle::make('rehearsed')->label('Rehearsed'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('song_title')->label('Song')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('evening_on')->label('Evening')->date()->sortable(),
                Tables\Columns\TextColumn::make('raga_name')->label('Raga')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('leader_name')->label('Leader')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('order_no')->label('Order')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('rehearsed')->label('Rehearsed')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
