<?php

namespace Platio\Sdk\Exception;

class ValidationException extends ApiException
{
    public function __construct(
        string $message = 'Validation error',
        private readonly array $errors = [],
        int $code = 422,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    /**
     * Get validation errors
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}