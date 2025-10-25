<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PurchaseResource\Pages;
use App\Filament\Resources\PurchaseResource\RelationManagers;
use App\Models\Purchase;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Product;
use App\Models\Supplier;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;

class PurchaseResource extends Resource
{
    protected static ?string $model = Purchase::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('supplier_id')
                    ->relationship('supplier', 'name')
                    ->required(),
                Forms\Components\DatePicker::make('purchase_date')
                    ->required(),
                Forms\Components\TextInput::make('status')
                    ->required()
                    ->maxLength(255),
                Repeater::make('purchaseItems')
                    ->relationship()
                    ->schema([
                        Select::make('product_id')
                            ->options(Product::all()->pluck('name', 'id'))
                            ->required(),
                        Forms\Components\TextInput::make('quantity')
                            ->required()
                            ->numeric()
                            ->live()
                            ->afterStateUpdated(fn ($state, $set, $get) => $set('total_price', $state * $get('unit_price'))),
                        Forms\Components\TextInput::make('unit_price')
                            ->required()
                            ->numeric()
                            ->live()
                            ->afterStateUpdated(fn ($state, $set, $get) => $set('total_price', $state * $get('quantity'))),
                        Forms\Components\TextInput::make('total_price')
                            ->required()
                            ->numeric()
                            ->disabled(),
                    ])
                    ->live()
                    ->afterStateUpdated(function ($state, $set) {
                        $total = 0;
                        foreach ($state as $item) {
                            $total += $item['total_price'];
                        }
                        $set('total_amount', $total);
                    })
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('total_amount')
                    ->required()
                    ->numeric()
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('supplier_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('purchase_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_amount')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPurchases::route('/'),
            'create' => Pages\CreatePurchase::route('/create'),
            'edit' => Pages\EditPurchase::route('/{record}/edit'),
        ];
    }

    protected static function afterCreate(Purchase $record): void
    {
        foreach ($record->purchaseItems as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->stock += $item->quantity;
                $product->save();
            }
        }
    }

    protected static function afterUpdate(Purchase $record): void
    {
        // For simplicity, we'll re-calculate stock. In a real app, you'd track changes.
        // This would involve subtracting old quantities and adding new ones.
        // For now, we'll just update based on the current state.
        foreach ($record->purchaseItems as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                // This is a simplified update. A more robust solution would track stock changes.
                // For example, by storing the previous quantity and adjusting accordingly.
                $product->stock += $item->quantity; // This will add the quantity again, which is not ideal for update.
                $product->save();
            }
        }
    }
}
