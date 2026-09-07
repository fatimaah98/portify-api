<?php

use App\Models\MediaLibrary;
use App\Models\Project;
use App\Models\ProjectLink;
use App\Models\User;
use App\Services\V1\General\Project\GetProjectService;
use App\Services\V1\General\Project\ProjectListService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createGeneralProjectUser(string $email): User
{
    return User::query()->create([
        'first_name' => 'Test',
        'email' => $email,
        'password' => 'password',
    ]);
}

function createGeneralProjectWithRelations(User $user): Project
{
    $media = MediaLibrary::query()->create([
        'title' => 'Project image',
        'slug' => 'project-image-'.fake()->uuid(),
        'user_id' => $user->id,
    ]);

    $project = $user->projects()->create([
        'title' => 'Public project',
        'summary' => 'Summary',
        'media_id' => $media->id,
    ]);

    ProjectLink::query()->create([
        'project_id' => $project->id,
        'label' => 'Website',
        'link' => 'https://example.com/project',
    ]);

    return $project;
}

test('general project list includes project media and links', function () {
    $user = createGeneralProjectUser('list@example.com');
    createGeneralProjectWithRelations($user);

    $paginator = app(ProjectListService::class)->execute($user);
    $project = $paginator->items()[0];
    $payload = $project->toArray();

    expect($project->relationLoaded('media'))->toBeTrue()
        ->and($project->relationLoaded('links'))->toBeTrue()
        ->and($payload['media']['url'])->not->toBeEmpty()
        ->and($payload['links'][0]['link'])->toBe('https://example.com/project');
});

test('general project details include project media and links', function () {
    $user = createGeneralProjectUser('details@example.com');
    $project = createGeneralProjectWithRelations($user);

    $result = app(GetProjectService::class)->execute($user, $project);
    $payload = $result->toArray();

    expect($result->relationLoaded('media'))->toBeTrue()
        ->and($result->relationLoaded('links'))->toBeTrue()
        ->and($payload['media']['url'])->not->toBeEmpty()
        ->and($payload['links'][0]['link'])->toBe('https://example.com/project');
});

test('general project details reject a project owned by another user', function () {
    $owner = createGeneralProjectUser('owner@example.com');
    $visitor = createGeneralProjectUser('visitor@example.com');
    $project = createGeneralProjectWithRelations($owner);

    app(GetProjectService::class)->execute($visitor, $project);
})->throws(AuthenticationException::class);
