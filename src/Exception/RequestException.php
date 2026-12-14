<?php

namespace Hks\CleverReach\Exception;

use Kirby\Exception\Exception;
use Kirby\Http\Remote;

class RequestException extends Exception
{
    protected static string $defaultKey = 'cleverreach.request';
    protected static string $defaultFallback = 'The request to CleverReach failed';
    protected static int $defaultHttpCode = 502;

    public static function fromRemote(Remote $remote): self
    {
        $status = $remote->code();

        $class = match ($status) {
            400 => ValidationException::class,
            401, 403 => AuthenticationException::class,
            404 => NotFoundException::class,
            429 => RateLimitException::class,
            default => self::class,
        };

        return new $class(
            data: [
                'status' => $status,
                'body' => $remote->content(),
            ],
            message: static::errorMessage($remote),
        );
    }

    public function statusCode(): ?int
    {
        return $this->getData()['status'] ?? null;
    }

    public function responseBody(): ?string
    {
        return $this->getData()['body'] ?? null;
    }

    protected static function errorMessage(Remote $remote): ?string
    {
        $content = $remote->json();
        $error = $content['error'] ?? $content['message'] ?? $content['error_description'] ?? null;

        if (is_array($error)) {
            $error = $error['message'] ?? null;
        }

        return is_string($error) && $error !== '' ? $error : null;
    }
}
