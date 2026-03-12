/**
 * Base error class for all Platio SDK errors.
 */
export class PlatioError extends Error {
  constructor(message: string) {
    super(message);
    this.name = 'PlatioError';
    Object.setPrototypeOf(this, new.target.prototype);
  }
}

/**
 * API error with HTTP status code and response body.
 */
export class ApiError extends PlatioError {
  public readonly statusCode: number;
  public readonly response: unknown;

  constructor(message: string, statusCode: number, response?: unknown) {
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
  constructor(message: string = 'Unauthenticated', response?: unknown) {
    super(message, 401, response);
    this.name = 'AuthenticationError';
  }
}

/**
 * Validation error (HTTP 422) with field-level error details.
 */
export class ValidationError extends ApiError {
  public readonly errors: Record<string, string[]>;

  constructor(
    message: string = 'Validation error',
    errors: Record<string, string[]> = {},
    response?: unknown,
  ) {
    super(message, 422, response);
    this.name = 'ValidationError';
    this.errors = errors;
  }
}

/**
 * Not found error (HTTP 404).
 */
export class NotFoundError extends ApiError {
  constructor(message: string = 'Not found', response?: unknown) {
    super(message, 404, response);
    this.name = 'NotFoundError';
  }
}
