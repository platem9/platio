import type { HttpClient } from '../http-client.js';
import type {
  Shop,
  UpdatePaymentSettingsRequest,
  UpdatePayoutSettingsRequest,
  ApiResponse,
} from '../models/index.js';

/**
 * API methods for managing shops.
 */
export class ShopsApi {
  constructor(private readonly httpClient: HttpClient) {}

  /** List all shops for the current user. */
  async list(): Promise<ApiResponse<Shop[]>> {
    return this.httpClient.get<ApiResponse<Shop[]>>('/shops');
  }

  /** Update payment notification settings for a shop. */
  async updatePaymentSettings(
    shopId: number,
    data: UpdatePaymentSettingsRequest,
  ): Promise<ApiResponse<{ success: boolean; message: string }>> {
    return this.httpClient.put(`/shops/${shopId}/payment-settings`, data);
  }

  /** Update payout notification settings for a shop. */
  async updatePayoutSettings(
    shopId: number,
    data: UpdatePayoutSettingsRequest,
  ): Promise<ApiResponse<{ success: boolean; message: string }>> {
    return this.httpClient.put(`/shops/${shopId}/payout-settings`, data);
  }
}
