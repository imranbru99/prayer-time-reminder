<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SalahDayResource\Pages;
use App\Models\SalahDay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SalahDayResource extends Resource
{
    protected static ?string $model = SalahDay::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Prayers';

    protected static ?string $modelLabel = 'Prayer Time Reminder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\DatePicker::make('salah_date')->label('Date'),
                Forms\Components\Select::make('method_name')->label('Method')->options(['umm_al_qura' => 'Umm Al Qura', 'mwl' => 'Mwl', 'isna' => 'Isna', 'egypt' => 'Egypt', 'karachi' => 'Karachi'])->required(),
                Forms\Components\TextInput::make('fajr_time')->label('Fajr')->required()->maxLength(180),
                Forms\Components\TextInput::make('dhuhr_time')->label('Dhuhr')->required()->maxLength(180),
                Forms\Components\TextInput::make('asr_time')->label('Asr')->required()->maxLength(180),
                Forms\Components\TextInput::make('maghrib_time')->label('Maghrib')->required()->maxLength(180),
                Forms\Components\TextInput::make('isha_time')->label('Isha')->required()->maxLength(180),
                Forms\Components\Select::make('in_jamaah')->label('Prayed in jamaah')->options(['fajr' => 'Fajr', 'dhuhr' => 'Dhuhr', 'asr' => 'Asr', 'maghrib' => 'Maghrib', 'isha' => 'Isha', 'none' => 'None'])->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('salah_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('method_name')->label('Method')->badge()->searchable(),
                Tables\Columns\TextColumn::make('fajr_time')->label('Fajr')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('dhuhr_time')->label('Dhuhr')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('asr_time')->label('Asr')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('maghrib_time')->label('Maghrib')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('isha_time')->label('Isha')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('in_jamaah')->label('Prayed in jamaah')->badge()->searchable(),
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
