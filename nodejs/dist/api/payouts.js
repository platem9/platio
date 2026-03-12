/**
 * API methods for payouts.
 */
export class PayoutsApi {
    httpClient;
    constructor(httpClient) {
        this.httpClient = httpClient;
    }
    /** List payouts with optional filters and pagination. */
    async list(filters) {
        return this.httpClient.get('/payouts', filters);
    }
    /** Create a new payout. */
    async create(data) {
        return this.httpClient.post('/payouts', data);
    }
    /** Get detailed information about a specific payout. */
    async get(id) {
        return this.httpClient.get(`/payouts/${id}`);
    }
}
//# sourceMappingURL=payouts.js.map