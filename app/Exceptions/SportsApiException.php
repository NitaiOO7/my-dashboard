<?php

namespace App\Exceptions;

use RuntimeException;

class SportsApiException extends RuntimeException
{
    public function __construct(
        string $message = 'Unable to fetch live matches.',
        private readonly bool $rateLimited = false,
        private readonly bool $connectionFailed = false,
    ) {
        parent::__construct($message);
    }

    public static function rateLimited(): self
    {
        return new self('Daily API limit reached.', true);
    }

    public static function connectionFailed(): self
    {
        return new self('Unable to connect to sports server.', false, true);
    }

    public static function failed(): self
    {
        return new self('Unable to fetch live matches.');
    }

    public function userMessage(): string
    {
        if ($this->rateLimited) {
            return "Daily API limit reached.\n\nPlease try again tomorrow.";
        }

        if ($this->connectionFailed) {
            return 'Unable to connect to sports server.';
        }

        return "Unable to fetch live matches.\n\nPlease try again later.";
    }
}
