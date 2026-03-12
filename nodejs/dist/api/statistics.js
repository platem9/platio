/**
 * API methods for statistics and analytics.
 */
export class StatisticsApi {
    httpClient;
    constructor(httpClient) {
        this.httpClient = httpClient;
    }
    /** Get aggregated statistics (KPI, chart data, withdrawals). */
    async get(params) {
        return this.httpClient.get('/statistics', params);
    }
    /** Get statistics breakdown by status and payment method. */
    async breakdown(params) {
        return this.httpClient.get('/statistics/breakdown', params);
    }
}
//# sourceMappingURL=statistics.js.map