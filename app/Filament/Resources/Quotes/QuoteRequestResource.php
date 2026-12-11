<?php

namespace App\Filament\Resources\Quotes;

use App\Filament\Resources\Quotes\Pages\ListQuoteRequests;
use App\Models\QuoteRequest;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QuoteRequestResource extends Resource
{
    protected static ?string $model = QuoteRequest::class;

    protected static ?string $navigationLabel = 'Solicitudes de cotización';

    protected static ?string $modelLabel = 'solicitud de cotización';

    protected static ?string $pluralModelLabel = 'solicitudes de cotización';

    protected static string|\UnitEnum|null $navigationGroup = 'Ventas';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Recibida')->dateTime()->sortable(),
                TextColumn::make('name')->label('Nombre')->searchable()->sortable(),
                TextColumn::make('company')->label('Empresa')->searchable(),
                TextColumn::make('email')->label('Correo')->searchable(),
                TextColumn::make('phone')->label('Teléfono'),
                TextColumn::make('product_interest')->label('Producto'),
                TextColumn::make('application')
                    ->label('¿Qué fabrica?')
                    ->wrap()
                    ->limit(100)
                    ->tooltip(fn ($state) => $state),
                SelectColumn::make('status')
                    ->label('Estado')
                    ->options([
                        'pendiente' => 'Pendiente',
                        'en_gestion' => 'En gestión',
                        'respondida' => 'Respondida',
                    ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListQuoteRequests::route('/'),
        ];
    }
}
