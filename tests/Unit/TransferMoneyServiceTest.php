<?php

namespace Tests\Unit;


use App\Http\Services\TransferMoneyService;
use App\Models\User;
use App\Models\UserBalances;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class TransferMoneyServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_transfer_updates_balances_and_creates_transactions()
    {
        $fromUser = User::factory()->create();
        $toUser   = User::factory()->create();

        UserBalances::create([
            'user_id' => $fromUser->id,
            'balance' => 20000,
        ]);

        UserBalances::create([
            'user_id' => $toUser->id,
            'balance' => 5000,
        ]);

        $service = new TransferMoneyService();

        $dto = $service->transferMoney($fromUser->id, $toUser->id, 10000, 'Test transfer');

        $this->assertEquals($fromUser->id, $dto->fromUserId);
        $this->assertEquals($toUser->id, $dto->toUserId);
        $this->assertEquals(10000, $dto->amount);
        $this->assertEquals(10000, $dto->fromBalance);
        $this->assertEquals(15000, $dto->toBalance);
        $this->assertEquals('Test transfer', $dto->comment);

        $this->assertDatabaseHas('user_balances', [
            'user_id' => $fromUser->id,
            'balance' => 10000,
        ]);
        $this->assertDatabaseHas('user_balances', [
            'user_id' => $toUser->id,
            'balance' => 15000,
        ]);
    }

    public function test_transfer_with_insufficient_balance_throws_exception()
    {
        $this->expectException(InvalidArgumentException::class);

        $fromUser = User::factory()->create();
        $toUser   = User::factory()->create();

        UserBalances::create([
            'user_id' => $fromUser->id,
            'balance' => 5000,
        ]);

        $service = new TransferMoneyService();

        $service->transferMoney($fromUser->id, $toUser->id, 10000, 'Too much');
    }

    public function test_transfer_to_same_user_throws_exception()
    {
        $this->expectException(InvalidArgumentException::class);

        $user = User::factory()->create();
        UserBalances::create([
            'user_id' => $user->id,
            'balance' => 20000,
        ]);

        $service = new TransferMoneyService();
        $service->transferMoney($user->id, $user->id, 1000, 'Self transfer');
    }

    public function test_transfer_with_invalid_amount_throws_exception()
    {
        $this->expectException(InvalidArgumentException::class);

        $fromUser = User::factory()->create();
        $toUser   = User::factory()->create();

        UserBalances::create([
            'user_id' => $fromUser->id,
            'balance' => 20000,
        ]);

        $service = new TransferMoneyService();
        $service->transferMoney($fromUser->id, $toUser->id, 0, 'Invalid amount');
    }
}
