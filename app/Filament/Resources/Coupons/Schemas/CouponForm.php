<?php

namespace App\Filament\Resources\Coupons\Schemas;

use App\Models\Coupon;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $state, callable $set) => $set('code', Str::upper($state))),
                Select::make('type')
                    ->options([
                        Coupon::TYPE_PERCENT => 'Porcentaje (%)',
                        Coupon::TYPE_FIXED => 'Monto fijo ($)',
                    ])
                    ->required()
                    ->default(Coupon::TYPE_PERCENT),
                TextInput::make('value')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                Toggle::make('is_active')
                    ->default(true),
                DateTimePicker::make('expires_at')
                    ->label('Vence el'),
                TextInput::make('max_redemptions')
                    ->label('Usos máximos')
                    ->numeric()
                    ->minValue(1),
                TextInput::make('times_redeemed')
                    ->label('Usos actuales')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false),
            ]);
    }
}
