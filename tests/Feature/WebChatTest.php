<?php

use App\Ai\Agents\Assistant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\Concerns\EnablesWebChat;

uses(EnablesWebChat::class, RefreshDatabase::class);

function chatMessage(string $text): array
{
    return ['messages' => [['id' => 'message-1', 'role' => 'user', 'content' => $text]]];
}

test('verified users can open the chat page', function () {
    $this->actingAs(User::factory()->create())
        ->get('/chat')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('chat')->has('chat'));
});

test('guests cannot use the web chat', function () {
    $this->get('/chat')->assertRedirect(route('login'));
    $this->postJson('/converse/assistant/web', chatMessage('Hello'))->assertUnauthorized();
});

test('unverified users cannot use the web chat', function () {
    Assistant::fake();
    $this->actingAs(User::factory()->unverified()->create());

    $this->get('/chat')->assertRedirect(route('verification.notice'));
    $this->postJson('/converse/assistant/web', chatMessage('Hello'))->assertForbidden();

    Assistant::assertNeverPrompted();
});

test('verified users can send a message to the assistant', function () {
    Assistant::fake(['The template is ready.']);

    $this->actingAs(User::factory()->create())
        ->postJson('/converse/assistant/web', chatMessage('Is the template ready?'))
        ->assertSuccessful();

    Assistant::assertPrompted('Is the template ready?');
});
