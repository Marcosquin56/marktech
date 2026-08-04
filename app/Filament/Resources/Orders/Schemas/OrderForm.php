<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user.name')
                    ->label('Cliente')
                    ->disabled()
                    ->dehydrated(false),
                Select::make('status')
                    ->options([
                        Order::STATUS_PENDING => 'Pendiente',
                        Order::STATUS_PAID => 'Pagado',
                        Order::STATUS_FAILED => 'Fallido',
                        Order::STATUS_CANCELLED => 'Cancelado',
                    ])
                    ->required(),
                TextInput::make('total')
                    ->required()
                    ->numeric()
                    ->prefix('$')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('shipping_cost')
                    ->label('Costo de envío')
                    ->numeric()
                    ->prefix('$')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('discount_amount')
                    ->label('Descuento')
                    ->numeric()
                    ->prefix('$')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('coupon_code')
                    ->label('Cupón usado')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('stripe_checkout_session_id')
                    ->label('Stripe Checkout Session')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('stripe_payment_intent_id')
                    ->label('Stripe Payment Intent')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('shipping_method')
                    ->label('Método de envío')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('shipping_name')
                    ->label('Nombre de contacto')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('shipping_phone')
                    ->label('Teléfono')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('shipping_address')
                    ->label('Dirección')
                    ->disabled()
                    ->dehydrated(false)
                    ->columnSpanFull(),
                TextInput::make('shipping_city')
                    ->label('Ciudad')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('shipping_state')
                    ->label('Provincia')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('shipping_postal_code')
                    ->label('Código postal')
                    ->disabled()
                    ->dehydrated(false),
            ]);
    }
}
