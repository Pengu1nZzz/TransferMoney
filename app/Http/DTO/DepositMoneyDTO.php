<?php

namespace App\Http\DTO;

class DepositMoneyDTO
{
    public function __construct(
        public readonly int $userId,
        public readonly int $balance,
        public readonly ?string $comment,
    ) {}
}
