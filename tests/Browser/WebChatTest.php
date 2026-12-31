<?php

use App\Ai\Agents\Assistant;
use App\Models\User;
use Tests\Concerns\EnablesWebChat;

uses(EnablesWebChat::class);

test('users can chat with the assistant and start a new conversation', function () {
    Assistant::fake(['The template is ready.']);
    $this->actingAs(User::factory()->create());

    visit('/chat')
        ->assertSee('How can I help?')
        ->fill('[aria-label="Message"]', 'Is the template ready?')
        ->click('[aria-label="Send"]')
        ->assertSee('The template is ready.')
        ->press('New chat')
        ->assertSee('How can I help?')
        ->assertDontSee('The template is ready.')
        ->assertNoJavaScriptErrors();
});
