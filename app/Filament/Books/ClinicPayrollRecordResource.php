<?php

namespace App\Filament\Books;

use App\Filament\Books\ClinicPayrollRecordResource\Pages;
use App\Models\ClinicPayrollRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClinicPayrollRecordResource extends Resource
{
    protected static ?string $model = ClinicPayrollRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Clinic Payroll';

    protected static ?string $modelLabel = 'Clinic Payroll';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('pay_period')->label('Pay period')->required()->maxLength(180),
                Forms\Components\TextInput::make('worker_name')->label('Worker')->required()->maxLength(180),
                Forms\Components\TextInput::make('hours_worked')->label('Hours')->numeric(),
                Forms\Components\Select::make('priority_band')->label('Priority')->options(['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'])->required(),
                Forms\Components\DateTimePicker::make('window_start')->label('Window start'),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pay_period')->label('Pay period')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('worker_name')->label('Worker')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hours_worked')->label('Hours')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('priority_band')->label('Priority')->badge()->searchable(),
                Tables\Columns\TextColumn::make('window_start')->label('Window start')->date()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
