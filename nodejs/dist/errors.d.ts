/**
 * Base error class for all Platio SDK errors.
 */
export declare class PlatioError extends Error {
    constructor(message: string);
}
/**
 * API error with HTTP status code and response body.
 */
export declare class ApiError extends PlatioError {
    readonly statusCode: number;
    readonly response: unknown;
    constructor(message: string, statusCode: number, response?: unknown);
}
/**
 * Authentication error (HTTP 401).
 */
export declare class AuthenticationError extends ApiError {
    constructor(message?: string, response?: unknown);
}
/**
 * Validation error (HTTP 422) with field-level error details.
 */
export declare class ValidationError extends ApiError {
    readonly errors: Record<string, string[]>;
    constructor(message?: string, errors?: Record<string, string[]>, response?: unknown);
}
/**
 * Not found error (HTTP 404).
 */
export declare class NotFoundError extends ApiError {
    constructor(message?: string, response?: unknown);
}
//# sourceMappingURL=errors.d.ts.map