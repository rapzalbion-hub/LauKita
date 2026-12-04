<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use App\Services\ImageUploadService;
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
                Forms\Components\TextInput::make('title')
                    ->label('Nama Produk')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, Forms\Set $set) =>
                        $set('slug', Str::slug($state))
                    ),
                Forms\Components\TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->unique(Product::class, 'slug', ignoreRecord: true),
                Forms\Components\RichEditor::make('description')
                    ->label('Deskripsi')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('price')
                    ->label('Harga (Rp)')
                    ->numeric()
                    ->required()
                    ->prefix('Rp'),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'active'      => 'Aktif',
                        'inactive'    => 'Nonaktif',
                        'coming_soon' => 'Coming Soon',
                    ])
                    ->default('active')
                    ->required(),
                Forms\Components\DateTimePicker::make('preorder_deadline')
                    ->label('Deadline Preorder')
                    ->nullable(),
                Forms\Components\Toggle::make('is_featured')
                    ->label('Tampilkan di Featured'),
            ])->columns(2),

            Forms\Components\Section::make('Thumbnail')->schema([
                Forms\Components\FileUpload::make('thumbnail')
                    ->label('Foto Utama')
                    ->image()
                    ->directory('products')
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('3:4')
                    ->disk('public'),
            ]),

            Forms\Components\Section::make('Varian Produk')->schema([
                Forms\Components\Repeater::make('variants')
                    ->relationship()
                    ->schema([
                        Forms\Components\TextInput::make('size')->label('Ukuran')->required(),
                        Forms\Components\TextInput::make('color')->label('Warna')->required(),
                        Forms\Components\TextInput::make('stock')->label('Stok')->numeric()->default(0)->required(),
                    ])
                    ->columns(3)
                    ->addActionLabel('Tambah Varian'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('thumbnail')
                ->label('Foto')
                ->disk('public')
                ->height(60)
                ->width(45),
            Tables\Columns\TextColumn::make('title')
                ->label('Nama Produk')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('price')
                ->label('Harga')
                ->money('IDR')
                ->sortable(),
            Tables\Columns\BadgeColumn::make('status')
                ->label('Status')
                ->colors([
                    'success' => 'active',
                    'danger'  => 'inactive',
                    'warning' => 'coming_soon',
                ]),
            Tables\Columns\IconColumn::make('is_featured')
                ->label('Featured')
                ->boolean(),
            Tables\Columns\TextColumn::make('preorder_deadline')
                ->label('Deadline')
                ->dateTime('d M Y')
                ->sortable(),
            Tables\Columns\TextColumn::make('created_at')
                ->label('Dibuat')
                ->dateTime('d M Y')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')
                ->options([
                    'active'      => 'Aktif',
                    'inactive'    => 'Nonaktif',
                    'coming_soon' => 'Coming Soon',
                ]),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ])
        ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit'   => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
