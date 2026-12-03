<?php

namespace App\Filament\Books;

use App\Filament\Books\AutomotiveBusinessPanelCrewResource\Pages;
use App\Models\AutomotiveBusinessPanelCrew;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AutomotiveBusinessPanelCrewResource extends Resource
{
    protected static ?string $model = AutomotiveBusinessPanelCrew::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Crew · Singapore';

    protected static ?string $modelLabel = 'Crew · Singapore';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('phone_no')->label('Phone')->required()->maxLength(180),
                Forms\Components\DatePicker::make('hired_on')->label('Hired'),
                Forms\Components\Toggle::make('active_crew')->label('Active'),
                Forms\Components\TextInput::make('skill_name')->label('Skill')->required()->maxLength(180),
                Forms\Components\DatePicker::make('review_on')->label('Review'),
                Forms\Components\Select::make('shift_name')->label('Shift')->options(['open' => 'Open', 'mid' => 'Mid', 'close' => 'Close', 'night' => 'Night'])->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('phone_no')->label('Phone')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hired_on')->label('Hired')->date()->sortable(),
                Tables\Columns\IconColumn::make('active_crew')->label('Active')->boolean(),
                Tables\Columns\TextColumn::make('skill_name')->label('Skill')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('review_on')->label('Review')->date()->sortable(),
                Tables\Columns\TextColumn::make('shift_name')->label('Shift')->badge()->searchable(),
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
