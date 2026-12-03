<?php

namespace App\Filament\Books;

use App\Filament\Books\EducationAnalyticsPartyResource\Pages;
use App\Models\EducationAnalyticsParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EducationAnalyticsPartyResource extends Resource
{
    protected static ?string $model = EducationAnalyticsParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Education Analytics';

    protected static ?string $modelLabel = 'Accounts · Education Analytics';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('learner_name')->label('Learner')->required()->maxLength(180),
                Forms\Components\TextInput::make('guardian_name')->label('Guardian')->required()->maxLength(180),
                Forms\Components\TextInput::make('attendance_pct')->label('Attendance')->numeric(),
                Forms\Components\DatePicker::make('enrolled_on')->label('Enrolled'),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\DatePicker::make('renewal_on')->label('Renewal'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('learner_name')->label('Learner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('guardian_name')->label('Guardian')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('attendance_pct')->label('Attendance')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('enrolled_on')->label('Enrolled')->date()->sortable(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('renewal_on')->label('Renewal')->date()->sortable(),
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
