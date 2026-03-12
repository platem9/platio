import type { HttpClient } from '../http-client.js';
import type { Shop, UpdatePaymentSettingsRequest, UpdatePayoutSettingsRequest, ApiResponse } from '../models/index.js';
/**
 * API methods for managing shops.
 */
export declare class ShopsApi {
    private readonly httpClient;
    constructor(httpClient: HttpClient);
    /** List all shops for the current user. */
    list(): Promise<ApiResponse<Shop[]>>;
    /** Update payment notification settings for a shop. */
    updatePaymentSettings(shopId: number, data: UpdatePaymentSettingsRequest): Promise<ApiResponse<{
        success: boolean;
        message: string;
    }>>;
    /** Update payout notification settings for a shop. */
    updatePayoutSettings(shopId: number, data: UpdatePayoutSettingsRequest): Promise<ApiResponse<{
        success: boolean;
        message: string;
    }>>;
}
//# sourceMappingURL=shops.d.ts.map