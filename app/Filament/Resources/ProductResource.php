<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Produk';
    protected static ?string $navigationGroup = 'Katalog';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Produk')->schema([
                Forms\Components\TextInput::make('code')
                    ->label('Kode Produk')
                    ->required()
                    ->maxLength(32)
                    ->unique(Product::class, 'code', ignoreRecord: true),
                Forms\Components\TextInput::make('name')
                    ->label('Nama Produk')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', Str::slug($state))),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(Product::class, 'slug', ignoreRecord: true),
                Forms\Components\Select::make('product_category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->columnSpanFull(),
                Forms\Components\TagsInput::make('contents_list')
                    ->label('Isi Menu')
                    ->separator(',')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('price')
                    ->label('Harga (Rp)')
                    ->numeric()
                    ->required()
                    ->prefix('Rp'),
                Forms\Components\TextInput::make('min_order')
                    ->label('Minimum Pesanan')
                    ->integer()
                    ->minValue(1)
                    ->default(1)
                    ->required(),
                Forms\Components\TextInput::make('unit')
                    ->label('Satuan')
                    ->placeholder('box atau paket')
                    ->required(),
                Forms\Components\TextInput::make('capacity_people')
                    ->label('Kapasitas Orang')
                    ->integer()
                    ->minValue(1),
                Forms\Components\Toggle::make('counts_toward_box_capacity')
                    ->label('Dihitung sebagai nasi box')
                    ->default(true),
                Forms\Components\Toggle::make('uses_rice')
                    ->label('Menggunakan nasi'),
                Forms\Components\Toggle::make('is_active')
                    ->label('Tersedia untuk dipesan')
                    ->default(true),
                Forms\Components\Toggle::make('is_featured')
                    ->label('Tampilkan di menu favorit'),
                Forms\Components\FileUpload::make('photo_path')
                    ->label('Foto Produk')
                    ->image()
                    ->disk('public')
                    ->directory('products')
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('4:3')
                    ->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('code')
                ->label('Kode')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('name')
                ->label('Nama Produk')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('category.name')
                ->label('Kategori'),
            Tables\Columns\TextColumn::make('price')
                ->label('Harga')
                ->money('IDR')
                ->sortable(),
            Tables\Columns\IconColumn::make('is_active')
                ->label('Tersedia')
                ->boolean(),
            Tables\Columns\IconColumn::make('is_featured')
                ->label('Menu Favorit')
                ->boolean(),
        ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
