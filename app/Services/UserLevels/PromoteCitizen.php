<?php

namespace App\Services\UserLevels;

use App\Models\Level\Level;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PromoteCitizen
{
    public function promote(int $userId, int $scoreIncrease): User
    {
        $user = DB::transaction(function () use ($userId, $scoreIncrease): User {
            $user = User::query()->lockForUpdate()->findOrFail($userId);
            $user->score = (int) ($user->score ?? 0) + $scoreIncrease;
            $user->save();

            $this->attachQualifyingLevels($user);

            return $user;
        });

        return $user->refresh()->load('levels');
    }

    private function attachQualifyingLevels(User $user): void
    {
        $previousLevel = $user->levels->sortByDesc(fn (Level $level) => $level->numeric_score)->first();
        $qualifyingLevels = Level::query()
            ->whereNumericScore('<=', (int) $user->score)
            ->orderByNumericScore()
            ->orderBy('id')
            ->get();
        $occurredAt = now('UTC')->format('Y-m-d H:i:s.u');
        $events = [];

        foreach ($qualifyingLevels as $level) {
            if ($previousLevel && $level->numeric_score <= $previousLevel->numeric_score) {
                continue;
            }

            $events[] = [
                'user_id' => $user->id,
                'event_type' => 'level_up',
                'source_id' => $level->id,
                'occurred_at' => $occurredAt,
                'payload' => json_encode([
                    'previous_level' => $previousLevel ? ['id' => $previousLevel->id, 'name' => $previousLevel->name] : null,
                    'new_level' => ['id' => $level->id, 'name' => $level->name],
                    'reward' => null,
                ], JSON_THROW_ON_ERROR),
            ];
            $previousLevel = $level;
        }

        if ($events !== []) {
            $user->levels()->attach(array_column($events, 'source_id'));
            DB::table('citizen_unseen_events')->upsert($events, ['user_id', 'event_type', 'source_id'], ['source_id']);
        }
    }
}
