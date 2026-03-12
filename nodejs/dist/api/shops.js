/**
 * API methods for managing shops.
 */
export class ShopsApi {
    httpClient;
    constructor(httpClient) {
        this.httpClient = httpClient;
    }
    /** List all shops for the current user. */
    async list() {
        return this.httpClient.get('/shops');
    }
    /** Update payment notification settings for a shop. */
    async updatePaymentSettings(shopId, data) {
        return this.httpClient.put(`/shops/${shopId}/payment-settings`, data);
    }
    /** Update payout notification settings for a shop. */
    async updatePayoutSettings(shopId, data) {
        return this.httpClient.put(`/shops/${shopId}/payout-settings`, data);
    }
}
//# sourceMappingURL=shops.js.map