/**
 * API methods for shop balances.
 */
export class BalancesApi {
    httpClient;
    constructor(httpClient) {
        this.httpClient = httpClient;
    }
    /** Get balances for a specific shop. */
    async getByShop(shopId) {
        return this.httpClient.get(`/shops/${shopId}/balances`);
    }
}
//# sourceMappingURL=balances.js.map