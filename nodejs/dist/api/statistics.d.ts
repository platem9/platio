import type { HttpClient } from '../http-client.js';
import type { Statistics, StatisticsBreakdown, StatisticsParams, BreakdownParams, ApiResponse } from '../models/index.js';
/**
 * API methods for statistics and analytics.
 */
export declare class StatisticsApi {
    private readonly httpClient;
    constructor(httpClient: HttpClient);
    /** Get aggregated statistics (KPI, chart data, withdrawals). */
    get(params: StatisticsParams): Promise<ApiResponse<Statistics>>;
    /** Get statistics breakdown by status and payment method. */
    breakdown(params: BreakdownParams): Promise<ApiResponse<StatisticsBreakdown>>;
}
//# sourceMappingURL=statistics.d.ts.map