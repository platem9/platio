import { PlatioConfig } from './config.js';
/**
 * Low-level HTTP client wrapping native fetch with authentication,
 * timeout and error handling.
 */
export declare class HttpClient {
    private readonly baseUrl;
    private readonly token;
    private readonly timeout;
    constructor(config: PlatioConfig);
    /**
     * Perform a GET request.
     */
    get<T>(path: string, params?: Record<string, unknown>): Promise<T>;
    /**
     * Perform a POST request.
     */
    post<T>(path: string, body?: unknown): Promise<T>;
    /**
     * Perform a PUT request.
     */
    put<T>(path: string, body?: unknown): Promise<T>;
    private buildUrl;
    private request;
    private handleErrorResponse;
}
//# sourceMappingURL=http-client.d.ts.map