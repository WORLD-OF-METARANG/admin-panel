<?php

namespace Tests\Concerns;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

trait CreatesUserLevelsApiSchema
{
    use CreatesLevelsApiSchema;

    protected function setUpUserLevelsApiSchema(): void
    {
        $this->setUpLevelsApiSchema();
        $this->ensureUsersScoreColumn();
        $this->createLevelUserPivotTable();
        Schema::create('citizen_unseen_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('event_type');
            $table->unsignedBigInteger('source_id');
            $table->dateTime('occurred_at', 6);
            $table->dateTime('seen_at', 6)->nullable();
            $table->json('payload');
            $table->unique(['user_id', 'event_type', 'source_id']);
        });
    }

    private function ensureUsersScoreColumn(): void
    {
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'score')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedBigInteger('score')->default(0);
            });
        }
    }

    private function createLevelUserPivotTable(): void
    {
        if (Schema::hasTable('level_user')) {
            return;
        }

        Schema::create('level_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('level_id');
            $table->timestamps();
        });
    }
}
