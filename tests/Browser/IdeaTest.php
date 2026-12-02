<?php

use App\Models\Idea;
use App\Models\User;

it('creates a new idea', function () {
    $this->actingAs($user = User::factory()->create());

    visit('/ideas')
        ->click('@create-idea-button')
        ->fill('title', 'Some example Title')
        ->click('@button-status-completed')
        ->fill('description', 'An example description')
        ->fill('@new-link', 'http://c3.com.sv')
        ->click('@submit-new-link-button')
        ->fill('@new-link', 'http://copa.c3.com.sv')
        ->click('@submit-new-link-button')
        ->fill('@new-step', 'Step 1')
        ->click('@submit-new-step-button')
        ->fill('@new-step', 'Step 2')
        ->click('@submit-new-step-button')
        ->click('Create')
        ->assertPathIs('/ideas');

    expect($idea = $user->ideas()->first())->toMatchArray([
        'title' => 'Some example Title',
        'status' => 'completed',
        'description' => 'An example description',
        'links' => ['http://c3.com.sv', 'http://copa.c3.com.sv'],
    ]);

    expect($idea->steps)->toHaveCount(2);

});

it('edits an existing idea', function () {
    $this->actingAs($user = User::factory()->create());

    Idea::factory()->for($user)->create();

    visit('/ideas')
        ->click('@edit-idea-button')
        ->fill('title', 'Some example Title')
        ->click('@button-status-completed')
        ->fill('description', 'An example description')
        ->fill('@new-link', 'http://c3.com.sv')
        ->click('@submit-new-link-button')
        ->fill('@new-link', 'http://copa.c3.com.sv')
        ->click('@submit-new-link-button')
        ->fill('@new-step', 'Step 1')
        ->click('@submit-new-step-button')
        ->fill('@new-step', 'Step 2')
        ->click('@submit-new-step-button')
        ->click('Create')
        ->assertPathIs('/ideas');

    expect($idea = $user->ideas()->first())->toMatchArray([
        'title' => 'Some example Title',
        'status' => 'completed',
        'description' => 'An example description',
        'links' => ['http://c3.com.sv', 'http://copa.c3.com.sv'],
    ]);

    expect($idea->steps)->toHaveCount(2);

});
