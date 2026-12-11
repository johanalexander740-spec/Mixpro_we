<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationLabel = 'Productos';

    protected static ?string $modelLabel = 'producto';

    protected static ?string $pluralModelLabel = 'productos';

    protected static string|\UnitEnum|null $navigationGroup = 'Contenido';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Toggle::make('is_active')->label('Publicado')->default(true),
            TextInput::make('code')->label('Código')->required()->maxLength(40),
            TextInput::make('slug')->label('URL')->required()->unique(ignoreRecord: true),
            TextInput::make('name')->label('Nombre')->required()->maxLength(255),
            TextInput::make('category')->label('Categoría'),
            Textarea::make('short_description')->label('Resumen')->required()->rows(3)->columnSpanFull(),
            Textarea::make('description')->label('Descripción ampliada')->rows(6)->columnSpanFull(),
            Textarea::make('uses')->label('Usos')->rows(3)->columnSpanFull(),
            TagsInput::make('applications')->label('Aplicaciones'),
            KeyValue::make('specifications')
                ->label('Ficha técnica / especificaciones')
                ->keyLabel('Parámetro')
                ->valueLabel('Valor')
                ->columnSpanFull(),
            FileUpload::make('image_path')
                ->label('Imagen del producto')
                ->image()
                ->disk('public')
                ->directory('productos'),
            FileUpload::make('technical_sheet_path')
                ->label('Ficha técnica PDF')
                ->disk('public')
                ->directory('fichas-tecnicas')
                ->acceptedFileTypes(['application/pdf'])
                ->maxSize(10240),
            TextInput::make('seo_title')->label('Título SEO')->maxLength(255),
            Textarea::make('meta_description')->label('Metadescripción SEO')->rows(3)->maxLength(320)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->label('Código')->searchable()->sortable(),
                TextColumn::make('name')->label('Producto')->searchable()->sortable(),
                IconColumn::make('is_active')->label('Publicado')->boolean(),
                TextColumn::make('updated_at')->label('Actualizado')->dateTime()->sortable(),
            ])
            ->recordActions([
                \Filament\Actions\EditAction::make(),
            ])
            ->toolbarActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
