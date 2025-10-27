<?php

namespace App\Http\DTO;

class TransferMoneyDto
{
    public function __construct(
        public readonly int $fromUserId,
        public readonly int $toUserId,
        public readonly int $fromBalance,
        public readonly int $toBalance,
        public readonly int $amount,
        public readonly ?string $comment,
    ) {}
}
