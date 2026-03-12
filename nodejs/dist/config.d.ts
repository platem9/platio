/**
 * Configuration for Platio SDK client.
 */
export interface PlatioConfig {
    /** Bearer token obtained from Platio dashboard. */
    token: string;
    /** API base URL. Defaults to https://platio.by/api/v3 */
    baseUrl?: string;
    /** Request timeout in milliseconds. Defaults to 30000 (30s). */
    timeout?: number;
}
export declare const DEFAULT_BASE_URL = "https://platio.by/api/v3";
export declare const DEFAULT_TIMEOUT = 30000;
//# sourceMappingURL=config.d.ts.map