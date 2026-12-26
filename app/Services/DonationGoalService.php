<?php

namespace App\Services;

use App\Models\CommandQueue;
use App\Models\DonationGoal;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DonationGoalService
{
    /** command_queue requires a player name; the reward is server-wide. */
    public const PLAYER_NAME = 'DonationGoal';

    private const TEST_USERNAMES = ['Taneq', 'DebugPlayer', 'webdev'];

    /**
     * Money collected inside the goal's window: paid and PENDING transactions.
     * Repeated checkout attempts (same player, same cart) count once: the paid rows
     * if there are any, otherwise a single PENDING amount.
     */
    public function collected(DonationGoal $goal): float
    {
        $window = fn () => PaymentTransaction::whereBetween('created_at', [$goal->starts_at, $goal->ends_at])
            ->whereNotIn('minecraft_username', self::TEST_USERNAMES)
            ->where('currency', 'EUR');

        $key   = fn ($tx) => $tx->minecraft_username . '|' . $tx->items_json;
        $cents = fn ($tx) => (int) round((float) $tx->amount * 100);

        $columns = ['minecraft_username', 'items_json', 'amount'];
        $paid    = $window()->paid()->get($columns);
        $pending = $window()->where('status', 'PENDING')->orderBy('id')->get($columns)->toBase()->keyBy($key);

        $total = $paid->sum($cents) + $pending->except($paid->map($key)->all())->sum($cents);

        return $total / 100;
    }

    /**
     * Queue the reward of every goal that has just been reached.
     * Never throws: it runs inside payment and page requests.
     */
    public function check(): void
    {
        try {
            // The hour of grace covers payments started before the end and finished after it.
            $goals = DonationGoal::whereNull('reached_at')
                ->where('starts_at', '<=', now())
                ->where('ends_at', '>', now()->subHour())
                ->get();

            foreach ($goals as $goal) {
                if ($this->collected($goal) >= (float) $goal->target_amount) {
                    $this->reward($goal);
                }
            }
        } catch (\Throwable $e) {
            Log::error('Donation goal check failed: ' . $e->getMessage());
        }
    }

    public function toArray(DonationGoal $goal): array
    {
        $collected = $this->collected($goal);
        $status    = $goal->status();

        return [
            'id'                => $goal->id,
            'title'             => $goal->title,
            'target_amount'     => (float) $goal->target_amount,
            'collected_amount'  => $collected,
            'currency'          => 'EUR',
            'percent'           => (int) min(100, floor($collected / (float) $goal->target_amount * 100)),
            'status'            => $status,
            'starts_at'         => $goal->starts_at->toIso8601String(),
            'ends_at'           => $goal->ends_at->toIso8601String(),
            'seconds_remaining' => max(0, (int) now()->diffInSeconds($goal->ends_at)),
            'reached_at'        => $goal->reached_at?->toIso8601String(),
        ];
    }

    private function reward(DonationGoal $goal): void
    {
        DB::transaction(function () use ($goal) {
            // Claim the goal first so concurrent requests cannot queue the reward twice.
            $claimed = DonationGoal::whereKey($goal->id)->whereNull('reached_at')->update(['reached_at' => now()]);
            if (!$claimed) {
                return;
            }

            foreach (preg_split('/\R/', $goal->command_text, -1, PREG_SPLIT_NO_EMPTY) as $line) {
                if (trim($line) === '') {
                    continue;
                }
                CommandQueue::create([
                    'transaction_id' => null,
                    'player_name'    => self::PLAYER_NAME,
                    'command_text'   => trim($line),
                    'status'         => 'pending',
                ]);
            }

            Log::info("Donation goal {$goal->id} reached, reward queued.");
        });
    }
}
