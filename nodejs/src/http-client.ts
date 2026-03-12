import { PlatioConfig, DEFAULT_BASE_URL, DEFAULT_TIMEOUT } from './config.js';
import {
  ApiError,
  AuthenticationError,
  NotFoundError,
  PlatioError,
  ValidationError,
} from './errors.js';

/**
 * Low-level HTTP client wrapping native fetch with authentication,
 * timeout and error handling.
 */
export class HttpClient {
  private readonly baseUrl: string;
  private readonly token: string;
  private readonly timeout: number;

  constructor(config: PlatioConfig) {
    this.baseUrl = (config.baseUrl ?? DEFAULT_BASE_URL).replace(/\/+$/, '');
    this.token = config.token;
    this.timeout = config.timeout ?? DEFAULT_TIMEOUT;
  }

  /**
   * Perform a GET request.
   */
  async get<T>(path: string, params?: Record<string, unknown>): Promise<T> {
    const url = this.buildUrl(path, params);
    return this.request<T>(url, { method: 'GET' });
  }

  /**
   * Perform a POST request.
   */
  async post<T>(path: string, body?: unknown): Promise<T> {
    const url = this.buildUrl(path);
    return this.request<T>(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: body !== undefined ? JSON.stringify(body) : undefined,
    });
  }

  /**
   * Perform a PUT request.
   */
  async put<T>(path: string, body?: unknown): Promise<T> {
    const url = this.buildUrl(path);
    return this.request<T>(url, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: body !== undefined ? JSON.stringify(body) : undefined,
    });
  }

  // ── private helpers ──────────────────────────────────────────────

  private buildUrl(path: string, params?: Record<string, unknown>): string {
    const url = new URL(`${this.baseUrl}${path}`);
    if (params) {
      for (const [key, value] of Object.entries(params)) {
        if (value !== undefined && value !== null) {
          url.searchParams.append(key, String(value));
        }
      }
    }
    return url.toString();
  }

  private async request<T>(url: string, init: RequestInit): Promise<T> {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), this.timeout);

    try {
      const response = await fetch(url, {
        ...init,
        signal: controller.signal,
        headers: {
          ...((init.headers as Record<string, string>) ?? {}),
          Authorization: `Bearer ${this.token}`,
          Accept: 'application/json',
        },
      });

      const body: unknown = await response.json().catch(() => null);

      if (!response.ok) {
        this.handleErrorResponse(response.status, body);
      }

      return body as T;
    } catch (error) {
      if (error instanceof ApiError) {
        throw error;
      }
      if (error instanceof DOMException && error.name === 'AbortError') {
        throw new PlatioError(`Request timed out after ${this.timeout}ms`);
      }
      throw new PlatioError(
        error instanceof Error ? error.message : 'Unknown request error',
      );
    } finally {
      clearTimeout(timer);
    }
  }

  private handleErrorResponse(status: number, body: unknown): never {
    const parsed = body as Record<string, unknown> | null;
    const message =
      (parsed && typeof parsed.message === 'string' ? parsed.message : '') ||
      `HTTP ${status}`;

    switch (status) {
      case 401:
        throw new AuthenticationError(message, body);
      case 404:
        throw new NotFoundError(message, body);
      case 422: {
        const errors =
          parsed && typeof parsed.errors === 'object' && parsed.errors !== null
            ? (parsed.errors as Record<string, string[]>)
            : {};
        throw new ValidationError(message, errors, body);
      }
      default:
        throw new ApiError(message, status, body);
    }
  }
}
