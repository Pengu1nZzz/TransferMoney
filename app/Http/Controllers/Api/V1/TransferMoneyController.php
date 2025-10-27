<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Services\DepositMoneyService;
use App\Http\Services\TransferMoneyService;
use App\Http\Services\WithdrawMoneyService;
use App\Models\UserBalances;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;

class TransferMoneyController extends Controller
{
    public function deposit(Request $request, DepositMoneyService $service)
    {
        $validate = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'comment' => 'nullable|string|max:255',
        ]);

        try {
            $dto = $service->depositMoney(
                $validate['user_id'],
                (int)($validate['amount'] * 100),
                $validate['comment'] ?? null,
            );
            return response()->json([
                'message' => 'Deposit successful',
                'balance' => $dto->balance / 100
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function withdraw(Request $request, WithdrawMoneyService $service)
    {
        $validate = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'comment' => 'nullable|string|max:255',
        ]);

        try {
            $dto = $service->withdrawMoney(
                $validate['user_id'],
                (int)($validate['amount'] * 100),
                $validate['comment'] ?? null,
            );
            return response()->json([
                'message' => 'Deposit successful',
                'balance' => $dto->balance / 100
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function transfer(Request $request, TransferMoneyService $service)
    {
        $validate = $request->validate([
            'from_user_id' => 'required|integer|exists:users,id',
            'to_user_id' => 'required|integer|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'comment' => 'nullable|string|max:255',
        ]);
        try {
            $dto = $service->transferMoney(
                $validate['from_user_id'],
                $validate['to_user_id'],
                (int)($validate['amount'] * 100),
                $validate['comment'] ?? null,
            );
            return response()->json([
                'message' => 'Transfer successful',
                'from_balance' => $dto->fromBalance / 100,
                'to_balance' => $dto->toBalance / 100
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function getBalance($user_id)
    {
        $balance = UserBalances::query()->where('user_id', $user_id)->select('id', 'balance')->first();
        if (!$balance) {
            return response()->json(['message' => 'Balance not found'], Response::HTTP_NOT_FOUND);
        }
        return response()->json($balance, Response::HTTP_OK);
    }

}
