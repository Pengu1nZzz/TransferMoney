<?php

namespace Tests\Unit;

use App\Http\Services\DepositMoneyService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepositMoneyServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_deposit_increases_user_balance()
    {
        $user   = User::factory()->create();
        $userId = $user->id;

        $service = new DepositMoneyService();

        $dto = $service->depositMoney($userId, 10000, 'Test deposit');

        $this->assertEquals($userId, $dto->userId);
        $this->assertEquals(10000, $dto->balance);
        $this->assertEquals('Test deposit', $dto->comment);

        $this->assertDatabaseHas('user_balances', [
            'user_id' => $userId,
            'balance' => 10000,
        ]);

        $this->assertDatabaseHas('user_transactions', [
            'to_user_id' => $userId,
            'amount' => 10000,
            'description' => 'Test deposit',
            'type' => 'deposit',
        ]);
    }

    public function test_deposit_with_invalid_amount_throws_exception()
    {
        $this->expectException(\InvalidArgumentException::class);

        $service = new DepositMoneyService();
        $service->depositMoney(1, 0, 'Invalid deposit');
    }
}
