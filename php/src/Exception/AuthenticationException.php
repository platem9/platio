<?php

namespace Platio\Sdk\Exception;

class AuthenticationException extends ApiException
{
    public function __construct(
        string $message = 'Unauthenticated',
        int $code = 401,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}