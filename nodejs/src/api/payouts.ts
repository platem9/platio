import type { HttpClient } from '../http-client.js';
import type {
  Payout,
  PayoutDetail,
  CreatePayoutRequest,
  PayoutFilters,
  ApiResponse,
  PaginatedResponse,
} from '../models/index.js';

/**
 * API methods for payouts.
 */
export class PayoutsApi {
  constructor(private readonly httpClient: HttpClient) {}

  /** List payouts with optional filters and pagination. */
  async list(
    filters?: PayoutFilters,
  ): Promise<PaginatedResponse<Payout>> {
    return this.httpClient.get<PaginatedResponse<Payout>>(
      '/payouts',
      filters as Record<string, unknown> | undefined,
    );
  }

  /** Create a new payout. */
  async create(
    data: CreatePayoutRequest,
  ): Promise<ApiResponse<{ id: number }>> {
    return this.httpClient.post('/payouts', data);
  }

  /** Get detailed information about a specific payout. */
  async get(id: number): Promise<ApiResponse<PayoutDetail>> {
    return this.httpClient.get<ApiResponse<PayoutDetail>>(
      `/payouts/${id}`,
    );
  }
}
