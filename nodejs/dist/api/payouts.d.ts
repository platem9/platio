import type { HttpClient } from '../http-client.js';
import type { Payout, PayoutDetail, CreatePayoutRequest, PayoutFilters, ApiResponse, PaginatedResponse } from '../models/index.js';
/**
 * API methods for payouts.
 */
export declare class PayoutsApi {
    private readonly httpClient;
    constructor(httpClient: HttpClient);
    /** List payouts with optional filters and pagination. */
    list(filters?: PayoutFilters): Promise<PaginatedResponse<Payout>>;
    /** Create a new payout. */
    create(data: CreatePayoutRequest): Promise<ApiResponse<{
        id: number;
    }>>;
    /** Get detailed information about a specific payout. */
    get(id: number): Promise<ApiResponse<PayoutDetail>>;
}
//# sourceMappingURL=payouts.d.ts.map