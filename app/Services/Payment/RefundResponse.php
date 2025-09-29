<?php

namespace App\Services\Payment;

class RefundResponse
{
    public function __construct(
        public bool $success,
        public ?string $refundId = null,
        public ?float $amount = null,
        public array $data = [],
        public ?string $error = null
    ) {}

    public function isSuccessful(): bool
    {
        return $this->success;
    }

    public static function success(string $refundId, float $amount, array $data = []): self
    {
        return new self(true, $refundId, $amount, $data);
    }

    public static function error(string $error, array $data = []): self
    {
        return new self(false, null, null, $data, $error);
    }
}