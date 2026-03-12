/**
 * API methods for payments.
 */
export class PaymentsApi {
    httpClient;
    constructor(httpClient) {
        this.httpClient = httpClient;
    }
    /** List payments with optional filters and pagination. */
    async list(filters) {
        return this.httpClient.get('/payments', filters);
    }
    /** Create a new payment. */
    async create(data) {
        return this.httpClient.post('/payments', data);
    }
    /** Get detailed information about a specific payment. */
    async get(id) {
        return this.httpClient.get(`/payments/${id}`);
    }
    /** Request a refund for a payment. */
    async refund(id) {
        return this.httpClient.put(`/payments/${id}`);
    }
    /** Get receipts for a specific payment. */
    async getReceipts(id) {
        return this.httpClient.get(`/payments/${id}/receipt`);
    }
}
//# sourceMappingURL=payments.js.map