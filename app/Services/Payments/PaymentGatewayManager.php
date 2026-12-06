<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayInterface;
use InvalidArgumentException;

class PaymentGatewayManager
{
    public function __construct(
        private readonly PayPalGateway $payPalGateway,
    ) {}

    public function driver(string $gateway = 'paypal'): PaymentGatewayInterface
    {
        return match (strtolower($gateway)) {
            'paypal' => $this->payPalGateway,
            default => throw new InvalidArgumentException("Unsupported payment gateway [{$gateway}]."),
        };
    }
}
