<?php

namespace App\Http\Services;

use App\Enum\TypeTransactions;
use App\Http\DTO\DepositMoneyDTO;
use App\Models\UserBalances;
use App\Models\UserTransactions;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class DepositMoneyService
{
    public function depositMoney(int $userId, int $money, ?string $comment = null): DepositMoneyDTO
    {
        if ($money <= 0) {
            throw new InvalidArgumentException('Money must be greater than 0');
        }
        return DB::transaction(function () use ($userId, $money, $comment) {
            $user = UserBalances::firstOrCreate(
                ['user_id' => $userId],
                ['balance' => 0]
            );
            $user->balance += $money;
            $user->save();

            UserTransactions::create([
                'from_user_id' => null,
                'to_user_id' => $userId,
                'type' => TypeTransactions::deposit,
                'amount' => $money,
                'description' => $comment,
            ]);

            return new DepositMoneyDTO(
                userId: $userId,
                balance: $user->balance,
                comment: $comment
            );
        });
    }

}
