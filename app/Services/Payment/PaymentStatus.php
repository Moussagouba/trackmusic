<?php

namespace App\Services\Payment;

class PaymentStatus
{
    public const PENDING = 'pending';
    public const COMPLETED = 'completed';
    public const FAILED = 'failed';
    public const CANCELLED = 'cancelled';

    public function __construct(
        public string $status,
        public ?string $transactionId = null,
        public array $data = []
    ) {}

    public function isSuccessful(): bool
    {
        return $this->status === self::COMPLETED;
    }

    public function isPending(): bool
    {
        return $this->status === self::PENDING;
    }

    public function isFailed(): bool
    {
        return in_array($this->status, [self::FAILED, self::CANCELLED]);
    }

    public static function success(?string $transactionId = null, array $data = []): self
    {
        return new self(self::COMPLETED, $transactionId, $data);
    }

    public static function pending(?string $transactionId = null, array $data = []): self
    {
        return new self(self::PENDING, $transactionId, $data);
    }

    public static function failed(?string $transactionId = null, array $data = []): self
    {
        return new self(self::FAILED, $transactionId, $data);
    }
}