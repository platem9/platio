import type { HttpClient } from '../http-client.js';
import type { Balance, ApiResponse } from '../models/index.js';
/**
 * API methods for shop balances.
 */
export declare class BalancesApi {
    private readonly httpClient;
    constructor(httpClient: HttpClient);
    /** Get balances for a specific shop. */
    getByShop(shopId: number): Promise<ApiResponse<Balance[]>>;
}
//# sourceMappingURL=balances.d.ts.map