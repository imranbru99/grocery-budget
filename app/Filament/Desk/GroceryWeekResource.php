<?php

namespace App\Filament\Desk;

use App\Filament\Desk\GroceryWeekResource\Pages;
use App\Models\GroceryWeek;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GroceryWeekResource extends Resource
{
    protected static ?string $model = GroceryWeek::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationLabel = 'Groceries';

    protected static ?string $modelLabel = 'Grocery Budget';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('week_of')->label('Week of'),
                Forms\Components\TextInput::make('cap')->label('Cap')->numeric(),
                Forms\Components\TextInput::make('shop_total')->label('Shop total')->numeric(),
                Forms\Components\TextInput::make('store')->label('Store')->required()->maxLength(180),
                Forms\Components\Toggle::make('over')->label('Over cap'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('week_of')->label('Week of')->date()->sortable(),
                Tables\Columns\TextColumn::make('cap')->label('Cap')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('shop_total')->label('Shop total')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('store')->label('Store')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('over')->label('Over cap')->boolean(),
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
