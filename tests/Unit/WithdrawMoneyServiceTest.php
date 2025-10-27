<?php

namespace Tests\Unit;

use App\Http\Services\WithdrawMoneyService;
use App\Models\User;
use App\Models\UserBalances;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WithdrawMoneyServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_withdraw_decreases_user_balance()
    {
        $user = User::factory()->create();

        UserBalances::create([
            'user_id' => $user->id,
            'balance' => 20000,
        ]);


        $service = new WithdrawMoneyService();

        $dto = $service->withdrawMoney($user->id, 10000, 'Test withdraw');

        $this->assertEquals($user->id, $dto->userId);
        $this->assertEquals(10000, $dto->balance);
        $this->assertEquals('Test withdraw', $dto->comment);

        $this->assertDatabaseHas('user_balances', [
            'user_id' => $user->id,
            'balance' => 10000,
        ]);

        $this->assertDatabaseHas('user_transactions', [
            'from_user_id' => $user->id,
            'to_user_id' => null,
            'amount' => 10000,
            'description' => 'Test withdraw',
            'type' => 'withdraw',
        ]);
    }

    public function test_withdraw_with_invalid_amount_throws_exception()
    {
        $this->expectException(\InvalidArgumentException::class);

        $service = new WithdrawMoneyService();
        $service->withdrawMoney(1, 0, 'Invalid deposit');
    }
}
