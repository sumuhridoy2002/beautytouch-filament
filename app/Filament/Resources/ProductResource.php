<?php

namespace App\Filament\Resources;

use App\DTOs\UpdateProductDTO;
use App\Enums\ProductStatus;
use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers\ProductImagesRelationManager;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Services\Catalog\ProductService;
use BackedEnum;
use UnitEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static string|UnitEnum|null $navigationGroup = 'Catalog';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('category_id')
                ->label('Category')
                ->options(fn (): array => Category::query()->orderBy('name')->pluck('name', 'id')->all())
                ->searchable()
                ->required(),
            Select::make('brand_id')
                ->label('Brand')
                ->options(fn (): array => Brand::query()->orderBy('name')->pluck('name', 'id')->all())
                ->searchable()
                ->required(),
            TextInput::make('name')
                ->required()
                ->maxLength(255),
            TextInput::make('slug')
                ->maxLength(255)
                ->helperText('Leave blank to auto-generate from name.'),
            TextInput::make('sku')
                ->required()
                ->maxLength(255),
            Textarea::make('short_description')
                ->columnSpanFull(),
            Textarea::make('description')
                ->columnSpanFull(),
            TextInput::make('regular_price')
                ->numeric()
                ->prefix('৳')
                ->required(),
            TextInput::make('sale_price')
                ->numeric()
                ->prefix('৳'),
            TextInput::make('stock_quantity')
                ->numeric()
                ->default(0)
                ->required(),
            FileUpload::make('thumbnail')
                ->image()
                ->disk('public')
                ->directory('uploads/products'),
            Toggle::make('is_featured')
                ->default(false),
            Toggle::make('show_on_homepage')
                ->default(false),
            Select::make('status')
                ->options(collect(ProductStatus::cases())->mapWithKeys(fn (ProductStatus $case) => [$case->value => $case->label()]))
                ->required()
                ->default(ProductStatus::Draft->value),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
                    ->disk('public'),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('sku')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->sortable(),
                TextColumn::make('brand.name')
                    ->sortable(),
                TextColumn::make('regular_price')
                    ->money('BDT')
                    ->sortable(),
                TextColumn::make('stock_quantity')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (ProductStatus $state): string => $state->label()),
                IconColumn::make('is_featured')
                    ->boolean(),
                IconColumn::make('show_on_homepage')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(collect(ProductStatus::cases())->mapWithKeys(fn (ProductStatus $case) => [$case->value => $case->label()])),
                SelectFilter::make('category_id')
                    ->label('Category')
                    ->options(fn (): array => Category::query()->orderBy('name')->pluck('name', 'id')->all()),
                SelectFilter::make('brand_id')
                    ->label('Brand')
                    ->options(fn (): array => Brand::query()->orderBy('name')->pluck('name', 'id')->all()),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->action(function (Product $record): void {
                        app(ProductService::class)->delete($record->id);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('activate')
                        ->label('Set Active')
                        ->action(function (Collection $records): void {
                            $service = app(ProductService::class);

                            foreach ($records as $record) {
                                $service->update($record->id, UpdateProductDTO::fromArray([
                                    'status' => ProductStatus::Active->value,
                                ]));
                            }
                        })
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('deactivate')
                        ->label('Set Inactive')
                        ->action(function (Collection $records): void {
                            $service = app(ProductService::class);

                            foreach ($records as $record) {
                                $service->update($record->id, UpdateProductDTO::fromArray([
                                    'status' => ProductStatus::Inactive->value,
                                ]));
                            }
                        })
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('draft')
                        ->label('Set Draft')
                        ->action(function (Collection $records): void {
                            $service = app(ProductService::class);

                            foreach ($records as $record) {
                                $service->update($record->id, UpdateProductDTO::fromArray([
                                    'status' => ProductStatus::Draft->value,
                                ]));
                            }
                        })
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make()
                        ->action(function (Collection $records): void {
                            $service = app(ProductService::class);

                            foreach ($records as $record) {
                                $service->delete($record->id);
                            }
                        }),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ProductImagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ])
            ->with(['category', 'brand']);
    }
}
