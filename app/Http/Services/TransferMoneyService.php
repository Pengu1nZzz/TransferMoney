<?php

namespace App\Http\Services;

use App\Enum\TypeTransactions;
use App\Http\DTO\TransferMoneyDto;
use App\Models\UserBalances;

use App\Models\UserTransactions;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TransferMoneyService
{
    public function transferMoney(int $fromUserId, int $toUserId, int $money, ?string $comment = null): TransferMoneyDto
    {
        if ($money <= 0) {
            throw new InvalidArgumentException('Money must be greater than 0');
        }
        if ($fromUserId === $toUserId) {
            throw new InvalidArgumentException('Cannot transfer to the same user');
        }
        return DB::transaction(function () use ($fromUserId, $toUserId, $money, $comment) {
            $fromUserBalance = UserBalances::firstOrCreate(
                ['user_id' => $fromUserId],
                ['balance' => 0]
            );
            if ($fromUserBalance->balance < $money) {
                throw new InvalidArgumentException('Insufficient balance');
            }
            $toUserBalance = UserBalances::firstOrCreate(
                ['user_id' => $toUserId],
                ['balance' => 0]
            );

            $fromUserBalance->balance -= $money;
            $fromUserBalance->save();

            UserTransactions::create([
                'from_user_id' => $fromUserId,
                'to_user_id' => $toUserId,
                'type' => TypeTransactions::transfer_out,
                'amount' => $money,
                'description' => $comment,
            ]);

            $toUserBalance->balance += $money;
            $toUserBalance->save();

            UserTransactions::create([
                'from_user_id' => $toUserId,
                'to_user_id' => $fromUserId,
                'type' => TypeTransactions::transfer_in,
                'amount' => $money,
                'description' => $comment,
            ]);

            return new TransferMoneyDto(
                fromUserId: $fromUserId,
                toUserId: $toUserId,
                fromBalance: $fromUserBalance->balance,
                toBalance: $toUserBalance->balance,
                amount: $money,
                comment: $comment,
            );
        });
    }
}
