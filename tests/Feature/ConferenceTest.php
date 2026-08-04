<?php

use App\Models\Conference;
use App\Models\User;

test('guest is redirected to login when viewing conferences index', function () {
    $this->get(route('conferences.index'))->assertRedirect(route('login'));
});

test('authenticated user can list conferences on the index page', function () {
    $user = User::factory()->create();
    $conference = Conference::factory()->create(['title' => 'An Excellent Conference']);

    $response = $this->actingAs($user)->get(route('conferences.index'));

    $response->assertOk()->assertSee('An Excellent Conference');
});

test('authenticated user can view a conference', function () {
    $user = User::factory()->create();
    $conference = Conference::factory()->create(['title' => 'An Excellent Conference']);

    $response = $this->actingAs($user)->get(route('conferences.show', $conference));

    $response->assertOk()->assertSee('An Excellent Conference');
});

test('authenticated user can favorite a conference', function () {
    $user = User::factory()->create();
    $conference = Conference::factory()->create();

    $response = $this->actingAs($user)->post(route('conferences.favorite', $conference));

    $response->assertOk()->assertJson(['favorited' => true]);

    $this->assertDatabaseHas('favorites', [
        'user_id' => $user->id,
        'conference_id' => $conference->id,
    ]);
});

test('authenticated user can unfavorite a previously favorited conference', function () {
    $user = User::factory()->create();
    $conference = Conference::factory()->create();
    $conference->toggleFavorite($user);

    $response = $this->actingAs($user)->post(route('conferences.favorite', $conference));

    $response->assertOk()->assertJson(['favorited' => false]);

    $this->assertDatabaseMissing('favorites', [
        'user_id' => $user->id,
        'conference_id' => $conference->id,
    ]);
});

test('guest cannot favorite a conference', function () {
    $conference = Conference::factory()->create();

    $this->post(route('conferences.favorite', $conference))->assertRedirect(route('login'));

    $this->assertDatabaseMissing('favorites', ['conference_id' => $conference->id]);
});
