import type { HttpClient } from '../http-client.js';
import type {
  Statistics,
  StatisticsBreakdown,
  StatisticsParams,
  BreakdownParams,
  ApiResponse,
} from '../models/index.js';

/**
 * API methods for statistics and analytics.
 */
export class StatisticsApi {
  constructor(private readonly httpClient: HttpClient) {}

  /** Get aggregated statistics (KPI, chart data, withdrawals). */
  async get(params: StatisticsParams): Promise<ApiResponse<Statistics>> {
    return this.httpClient.get<ApiResponse<Statistics>>(
      '/statistics',
      params as unknown as Record<string, unknown>,
    );
  }

  /** Get statistics breakdown by status and payment method. */
  async breakdown(
    params: BreakdownParams,
  ): Promise<ApiResponse<StatisticsBreakdown>> {
    return this.httpClient.get<ApiResponse<StatisticsBreakdown>>(
      '/statistics/breakdown',
      params as unknown as Record<string, unknown>,
    );
  }
}
