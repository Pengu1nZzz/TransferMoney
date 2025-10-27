<?php

namespace App\Http\Services;

use App\Enum\TypeTransactions;
use App\Http\DTO\WithdrawMoneyDto;
use App\Models\UserBalances;
use App\Models\UserTransactions;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class WithdrawMoneyService
{
    public function withdrawMoney(int $userId, int $money, ?string $comment = null): WithdrawMoneyDto
    {
        if ($money <= 0) {
            throw new InvalidArgumentException('Money must be greater than 0');
        }
        return DB::transaction(function () use ($userId, $money, $comment) {
            $user = UserBalances::firstOrCreate(
                ['user_id' => $userId],
                ['balance' => 0]
            );
            if ($user->balance < $money) {
                throw new InvalidArgumentException('Insufficient balance');
            }
            $user->balance -= $money;
            $user->save();

            UserTransactions::create([
                'from_user_id' => $userId,
                'to_user_id' => null,
                'type' => TypeTransactions::withdraw,
                'amount' => $money,
                'description' => $comment,
            ]);
            return new WithdrawMoneyDto(
                userId: $userId,
                balance: $user->balance,
                comment: $comment
            );
        });
    }
}
