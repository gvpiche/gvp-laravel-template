<?php

use App\Ai\Agents\Assistant;

it('answers a simple question', function () {
    expect(Assistant::class)
        ->prompt('What is the capital of France? Answer with the city name only.')
        ->toContain('Paris');
});
