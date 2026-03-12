import type { HttpClient } from '../http-client.js';
import type { Balance, ApiResponse } from '../models/index.js';

/**
 * API methods for shop balances.
 */
export class BalancesApi {
  constructor(private readonly httpClient: HttpClient) {}

  /** Get balances for a specific shop. */
  async getByShop(shopId: number): Promise<ApiResponse<Balance[]>> {
    return this.httpClient.get<ApiResponse<Balance[]>>(
      `/shops/${shopId}/balances`,
    );
  }
}
