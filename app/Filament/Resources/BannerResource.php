<?php

namespace App\Filament\Resources;

use App\DTOs\UpdateBannerDTO;
use App\Enums\BannerStatus;
use App\Filament\Resources\BannerResource\Pages;
use App\Models\Banner;
use App\Services\Settings\BannerService;
use BackedEnum;
use UnitEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Marketing';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->required()
                ->maxLength(255),
            FileUpload::make('image')
                ->image()
                ->disk('public')
                ->directory('uploads/banners')
                ->required(),
            TextInput::make('link')
                ->url()
                ->maxLength(255),
            TextInput::make('sort_order')
                ->numeric()
                ->default(0)
                ->required(),
            Select::make('status')
                ->options(collect(BannerStatus::cases())->mapWithKeys(fn (BannerStatus $case) => [$case->value => $case->label()]))
                ->required()
                ->default(BannerStatus::Active->value),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->disk('public'),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('link')
                    ->limit(30)
                    ->toggleable(),
                TextColumn::make('sort_order')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (BannerStatus $state): string => $state->label()),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(collect(BannerStatus::cases())->mapWithKeys(fn (BannerStatus $case) => [$case->value => $case->label()])),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->action(function (Banner $record): void {
                        app(BannerService::class)->delete($record->id);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('activate')
                        ->label('Activate')
                        ->action(function (Collection $records): void {
                            $service = app(BannerService::class);

                            foreach ($records as $record) {
                                $service->update($record->id, UpdateBannerDTO::fromArray([
                                    'status' => BannerStatus::Active->value,
                                ]));
                            }
                        })
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('deactivate')
                        ->label('Deactivate')
                        ->action(function (Collection $records): void {
                            $service = app(BannerService::class);

                            foreach ($records as $record) {
                                $service->update($record->id, UpdateBannerDTO::fromArray([
                                    'status' => BannerStatus::Inactive->value,
                                ]));
                            }
                        })
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make()
                        ->action(function (Collection $records): void {
                            $service = app(BannerService::class);

                            foreach ($records as $record) {
                                $service->delete($record->id);
                            }
                        }),
                ]),
            ])
            ->defaultSort('sort_order');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
