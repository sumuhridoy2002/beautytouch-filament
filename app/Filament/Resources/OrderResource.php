<?php

namespace App\Filament\Resources;

use App\DTOs\UpdateOrderStatusDTO;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Exceptions\InvalidOrderTransitionException;
use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Services\Order\OrderService;
use BackedEnum;
use UnitEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedShoppingCart;

    protected static string|UnitEnum|null $navigationGroup = 'Sales';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'order_number';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Order Details')
                ->schema([
                    TextEntry::make('order_number'),
                    TextEntry::make('customer.name')
                        ->label('Customer'),
                    TextEntry::make('phone'),
                    TextEntry::make('status')
                        ->badge()
                        ->formatStateUsing(fn (OrderStatus $state): string => $state->label()),
                    TextEntry::make('payment_method')
                        ->label('Payment Method')
                        ->formatStateUsing(fn (PaymentMethod $state): string => $state->label()),
                    TextEntry::make('payment_status')
                        ->badge()
                        ->formatStateUsing(fn (PaymentStatus $state): string => $state->label()),
                    TextEntry::make('subtotal')
                        ->money('BDT'),
                    TextEntry::make('delivery_charge')
                        ->money('BDT'),
                    TextEntry::make('discount')
                        ->money('BDT'),
                    TextEntry::make('total')
                        ->money('BDT'),
                    TextEntry::make('address')
                        ->columnSpanFull(),
                    TextEntry::make('notes')
                        ->columnSpanFull(),
                    TextEntry::make('created_at')
                        ->dateTime(),
                ])
                ->columns(3),
            Section::make('Order Items')
                ->schema([
                    RepeatableEntry::make('items')
                        ->schema([
                            TextEntry::make('product_name_snapshot')
                                ->label('Product'),
                            TextEntry::make('product_sku_snapshot')
                                ->label('SKU'),
                            TextEntry::make('quantity'),
                            TextEntry::make('price_snapshot')
                                ->money('BDT')
                                ->label('Unit Price'),
                            TextEntry::make('subtotal')
                                ->money('BDT'),
                        ])
                        ->columns(5),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer.name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('phone')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('total')
                    ->money('BDT')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (OrderStatus $state): string => $state->label()),
                TextColumn::make('payment_status')
                    ->badge()
                    ->formatStateUsing(fn (PaymentStatus $state): string => $state->label())
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(collect(OrderStatus::cases())->mapWithKeys(fn (OrderStatus $case) => [$case->value => $case->label()])),
            ])
            ->recordActions([
                ViewAction::make(),
                ...self::getOrderStatusActions(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    /**
     * @return list<Action>
     */
    public static function getOrderStatusActions(): array
    {
        return [
            self::makeOrderStatusAction(OrderStatus::Confirmed, 'Confirm', Heroicon::OutlinedCheckCircle),
            self::makeOrderStatusAction(OrderStatus::Processing, 'Mark Processing', Heroicon::OutlinedCog6Tooth),
            self::makeOrderStatusAction(OrderStatus::Shipped, 'Ship', Heroicon::OutlinedTruck),
            self::makeOrderStatusAction(OrderStatus::Delivered, 'Deliver', Heroicon::OutlinedCheckBadge),
            self::makeOrderStatusAction(OrderStatus::Cancelled, 'Cancel', Heroicon::OutlinedXCircle),
        ];
    }

    public static function makeOrderStatusAction(OrderStatus $status, string $label, string | BackedEnum $icon): Action
    {
        return Action::make($status->value)
            ->label($label)
            ->icon($icon)
            ->visible(fn (Order $record): bool => $record->status->canTransitionTo($status))
            ->requiresConfirmation()
            ->action(function (Order $record) use ($status, $label): void {
                try {
                    app(OrderService::class)->updateStatus(
                        $record->id,
                        new UpdateOrderStatusDTO($status),
                    );

                    Notification::make()
                        ->success()
                        ->title("Order {$label}")
                        ->body("Order {$record->order_number} has been updated.")
                        ->send();
                } catch (InvalidOrderTransitionException $exception) {
                    Notification::make()
                        ->danger()
                        ->title('Status update failed')
                        ->body($exception->getMessage())
                        ->send();
                }
            });
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['customer', 'items']);
    }
}
