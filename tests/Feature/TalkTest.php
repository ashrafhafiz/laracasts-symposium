<?php

use App\Enums\TalkType;
use App\Models\Talk;
use App\Models\User;

test('talk can be created with a valid type', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post('/talks', [
            'title' => 'An Excellent Talk',
            'type' => TalkType::STANDARD->value,
            'length' => '30',
            'abstract' => 'A talk about something excellent.',
            'organizer_notes' => 'No special requirements.',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/talks');

    $this->assertDatabaseHas('talks', [
        'user_id' => $user->id,
        'title' => 'An Excellent Talk',
        'type' => TalkType::STANDARD->value,
    ]);
});

test('talk cannot be created with an invalid type', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post('/talks', [
            'title' => 'An Excellent Talk',
            'type' => 'not-a-real-type',
        ]);

    $response->assertSessionHasErrors('type');

    $this->assertDatabaseCount(Talk::class, 0);
});

test('owner can view their talk', function () {
    $user = User::factory()->create();
    $talk = Talk::factory()->create(['user_id' => $user->id, 'title' => 'An Excellent Talk']);

    $response = $this->actingAs($user)->get(route('talks.show', $talk));

    $response->assertOk()->assertSee('An Excellent Talk');
});

test('a user cannot view another user\'s talk', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $talk = Talk::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($otherUser)->get(route('talks.show', $talk))->assertForbidden();
});

test('owner can view the edit form for their talk', function () {
    $user = User::factory()->create();
    $talk = Talk::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->get(route('talks.edit', $talk));

    $response->assertOk();
});

test('owner can update their talk', function () {
    $user = User::factory()->create();
    $talk = Talk::factory()->create(['user_id' => $user->id, 'title' => 'Old Title']);

    $response = $this
        ->actingAs($user)
        ->put(route('talks.update', $talk), [
            'title' => 'New Title',
            'type' => TalkType::KEYNOTE->value,
            'length' => '45',
            'abstract' => 'Updated abstract.',
            'organizer_notes' => 'Updated notes.',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('talks.show', $talk));

    $this->assertDatabaseHas('talks', [
        'id' => $talk->id,
        'title' => 'New Title',
        'type' => TalkType::KEYNOTE->value,
    ]);
});

test('owner can delete their talk', function () {
    $user = User::factory()->create();
    $talk = Talk::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->delete(route('talks.destroy', $talk));

    $response->assertRedirect(route('talks.index'));

    $this->assertDatabaseMissing('talks', ['id' => $talk->id]);
});

test('a user cannot edit another user\'s talk', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $talk = Talk::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($otherUser)->get(route('talks.edit', $talk))->assertForbidden();
    $this->actingAs($otherUser)->put(route('talks.update', $talk), ['title' => 'Hijacked'])->assertForbidden();
});

test('a user cannot delete another user\'s talk', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $talk = Talk::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($otherUser)->delete(route('talks.destroy', $talk))->assertForbidden();

    $this->assertDatabaseHas('talks', ['id' => $talk->id]);
});

test('User can list his own talks on the talks index page', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $talk = Talk::factory()->create(['user_id' => $owner->id]);

    $this->assertDatabaseHas('talks', ['id' => $talk->id]);

    $response = $this->actingAs($owner)->get(route('talks.index'))->assertSee($talk->title);
    $response->assertOk();
});

test('User can not list other users\' talks on the talks index page', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $talk = Talk::factory()->create(['user_id' => $owner->id]);
    // dd($talk->title);

    $this->assertDatabaseHas('talks', ['id' => $talk->id]);

    // $this->actingAs($otherUser)->get(route('talks.index'))->assertOk();
    $response = $this->actingAs($otherUser)->get(route('talks.index'))->assertDontSee($talk->title);
    $response->assertOk();
});
