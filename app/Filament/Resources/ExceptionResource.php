<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExceptionResource\Pages\ListExceptions;
use App\Models\Exception;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExceptionResource extends Resource
{
    protected static ?string $model = Exception::class;

    protected static ?string $modelLabel = 'error';

    protected static ?string $pluralModelLabel = 'Errores';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Fecha')->dateTime('d/m/Y H:i:s')->sortable(),
                TextColumn::make('type')->label('Excepción')->searchable()->wrap(),
                TextColumn::make('route')->label('Ruta')->searchable()->placeholder('—'),
                TextColumn::make('method')->label('Método')->placeholder('—'),
                TextColumn::make('status')->label('Estado HTTP')->badge(),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListExceptions::route('/')];
    }
}
