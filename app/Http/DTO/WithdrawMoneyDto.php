<?php

namespace App\Http\DTO;

class WithdrawMoneyDto
{
    public function __construct(
        public readonly int $userId,
        public readonly int $balance,
        public readonly ?string $comment,
    ) {}
}
