<?php

use App\Ai\Agents\Assistant;
use Laravel\Converse\Facades\Converse;

Converse::agent('assistant', Assistant::class)
    ->connections([
        ...(config('converse.web_chat_enabled') ? ['web'] : []),
        // 'slack',
        // 'telegram',
        // 'teams',
    ]);
