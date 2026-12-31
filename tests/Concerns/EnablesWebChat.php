<?php

namespace Tests\Concerns;

use Illuminate\Foundation\Application;

trait EnablesWebChat
{
    /**
     * Create the application with the web chat enabled, as its routes are registered at boot.
     *
     * Server variables take precedence over the values in phpunit.xml and .env.
     */
    public function createApplication(): Application
    {
        $_SERVER['CONVERSE_WEB_CHAT_ENABLED'] = 'true';

        try {
            return parent::createApplication();
        } finally {
            unset($_SERVER['CONVERSE_WEB_CHAT_ENABLED']);
        }
    }
}
