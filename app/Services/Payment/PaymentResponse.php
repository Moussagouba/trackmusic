<?php

namespace App\Services\Payment;

class PaymentResponse
{
    public function __construct(
        public bool $success,
        public ?string $transactionId = null,
        public ?string $paymentUrl = null,
        public array $data = [],
        public ?string $error = null
    ) {}

    public static function success(string $transactionId, ?string $paymentUrl = null, array $data = []): self
    {
        return new self(true, $transactionId, $paymentUrl, $data);
    }

    public static function error(string $error, array $data = []): self
    {
        return new self(false, null, null, $data, $error);
    }
}