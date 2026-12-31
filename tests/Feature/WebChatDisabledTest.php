<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

test('the web chat is not exposed by default', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/chat')->assertNotFound();
    $this->post('/chat/new')->assertNotFound();
    $this->postJson('/converse/assistant/web')->assertNotFound();

    expect(Route::has('converse.web.send'))->toBeFalse();
});
