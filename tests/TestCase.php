<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Clean up MongoDB collections before each test to mimic RefreshDatabase behavior
        $collections = ['users', 'tasks', 'categories', 'reminders', 'task_notes', 'activity_logs'];
        foreach ($collections as $collection) {
            \Illuminate\Support\Facades\DB::connection('mongodb')->table($collection)->delete();
        }
    }
    public function assertDatabaseHas($table, array $data = [], $connection = null)
    {
        return parent::assertDatabaseHas($table, $data, $connection ?: 'mongodb');
    }

    public function assertDatabaseMissing($table, array $data = [], $connection = null)
    {
        return parent::assertDatabaseMissing($table, $data, $connection ?: 'mongodb');
    }
}
