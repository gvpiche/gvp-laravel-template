<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Converse\Facades\Converse;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('chat', function (Request $request) {
        return Inertia::render('chat', [
            'chat' => Converse::chat('assistant', new: $request->session()->has('new_conversation')),
        ]);
    })->name('chat');

    Route::post('chat/new', function () {
        return to_route('chat')->with('new_conversation', true);
    })->name('chat.new');
});
