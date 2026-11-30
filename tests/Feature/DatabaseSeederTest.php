<?php

use App\Models\LinkProject;
use App\Models\Project;
use App\Models\ProjectUser;
use App\Models\Role;
use App\Models\User;

test('database seeder uses every factory', function () {
    $this->seed();

    expect(User::count())->toBe(4)
        ->and(Role::count())->toBe(1)
        ->and(Project::count())->toBe(1)
        ->and(ProjectUser::count())->toBe(1)
        ->and(LinkProject::count())->toBe(1);
});
