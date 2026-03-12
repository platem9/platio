/**
 * Base error class for all Platio SDK errors.
 */
export class PlatioError extends Error {
    constructor(message) {
        super(message);
        this.name = 'PlatioError';
        Object.setPrototypeOf(this, new.target.prototype);
    }
}
/**
 * API error with HTTP status code and response body.
 */
export class ApiError extends PlatioError {
    statusCode;
    response;
    constructor(message, statusCode, response) {
        super(message);
        this.name = 'ApiError';
        this.statusCode = statusCode;
        this.response = response;
    }
}
/**
 * Authentication error (HTTP 401).
 */
export class AuthenticationError extends ApiError {
    constructor(message = 'Unauthenticated', response) {
        super(message, 401, response);
        this.name = 'AuthenticationError';
    }
}
/**
 * Validation error (HTTP 422) with field-level error details.
 */
export class ValidationError extends ApiError {
    errors;
    constructor(message = 'Validation error', errors = {}, response) {
        super(message, 422, response);
        this.name = 'ValidationError';
        this.errors = errors;
    }
}
/**
 * Not found error (HTTP 404).
 */
export class NotFoundError extends ApiError {
    constructor(message = 'Not found', response) {
        super(message, 404, response);
        this.name = 'NotFoundError';
    }
}
//# sourceMappingURL=errors.js.map