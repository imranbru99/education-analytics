<?php

namespace App\Filament\Books;

use App\Filament\Books\EducationAnalyticsCrewResource\Pages;
use App\Models\EducationAnalyticsCrew;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EducationAnalyticsCrewResource extends Resource
{
    protected static ?string $model = EducationAnalyticsCrew::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Crew · Busan';

    protected static ?string $modelLabel = 'Crew · Busan';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('phone_no')->label('Phone')->required()->maxLength(180),
                Forms\Components\TextInput::make('hours_week')->label('Hours this week')->numeric(),
                Forms\Components\TextInput::make('skill_name')->label('Skill')->required()->maxLength(180),
                Forms\Components\DatePicker::make('review_on')->label('Review'),
                Forms\Components\TextInput::make('badge_code')->label('Badge')->required()->maxLength(180),
                Forms\Components\TextInput::make('hourly_rate')->label('Hourly rate')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('phone_no')->label('Phone')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hours_week')->label('Hours this week')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('skill_name')->label('Skill')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('review_on')->label('Review')->date()->sortable(),
                Tables\Columns\TextColumn::make('badge_code')->label('Badge')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hourly_rate')->label('Hourly rate')->searchable()->sortable(),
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
