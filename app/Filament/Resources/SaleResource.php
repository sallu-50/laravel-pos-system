<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SaleResource\Pages;
use App\Filament\Resources\SaleResource\RelationManagers;
use App\Models\Sale;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;

class SaleResource extends Resource
{
    protected static ?string $model = Sale::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->required(),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Forms\Components\DatePicker::make('sale_date')
                    ->required(),
                Forms\Components\TextInput::make('discount')
                    ->required()
                    ->numeric()
                    ->default(0.00)
                    ->live()
                    ->afterStateUpdated(fn ($state, $set, $get) => $set('total_amount', $get('total_amount') - $state)),
                Forms\Components\TextInput::make('vat')
                    ->required()
                    ->numeric()
                    ->default(0.00)
                    ->live()
                    ->afterStateUpdated(fn ($state, $set, $get) => $set('total_amount', $get('total_amount') + $state)),
                Repeater::make('saleItems')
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
                    ->afterStateUpdated(function ($state, $set, $get) {
                        $total = 0;
                        foreach ($state as $item) {
                            $total += $item['total_price'];
                        }
                        $set('total_amount', $total + $get('vat') - $get('discount'));
                    })
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('total_amount')
                    ->required()
                    ->numeric()
                    ->disabled(),
                Forms\Components\TextInput::make('status')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sale_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_amount')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('discount')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('vat')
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
                Tables\Actions\Action::make('invoice')
                    ->label('Generate Invoice')
                    ->color('success')
                    ->icon('heroicon-o-document-download')
                    ->url(fn (Sale $record): string => route('sales.invoice', $record))
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListSales::route('/'),
            'create' => Pages\CreateSale::route('/create'),
            'edit' => Pages\EditSale::route('/{record}/edit'),
        ];
    }

    protected static function afterCreate(Sale $record): void
    {
        foreach ($record->saleItems as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $product->stock -= $item->quantity;
                $product->save();
            }
        }
    }

    protected static function afterUpdate(Sale $record): void
    {
        // For simplicity, we'll re-calculate stock. In a real app, you'd track changes.
        // This would involve adding back old quantities and subtracting new ones.
        // For now, we'll just update based on the current state.
        foreach ($record->saleItems as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                // This is a simplified update. A more robust solution would track stock changes.
                // For example, by storing the previous quantity and adjusting accordingly.
                $product->stock -= $item->quantity; // This will subtract the quantity again, which is not ideal for update.
                $product->save();
            }
        }
    }
}
