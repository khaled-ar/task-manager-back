<?php

use App\Models\Task;
use Tests\TestCase;

uses(TestCase::class);

test('Adding fake tasks', function () {
    Task::factory()->count(40)->create();
    expect(Task::count())->toBe(40);
});
