import type { HttpClient } from '../http-client.js';
import type { Payment, PaymentDetail, Receipt, CreatePaymentRequest, PaymentFilters, ApiResponse, PaginatedResponse } from '../models/index.js';
/**
 * API methods for payments.
 */
export declare class PaymentsApi {
    private readonly httpClient;
    constructor(httpClient: HttpClient);
    /** List payments with optional filters and pagination. */
    list(filters?: PaymentFilters): Promise<PaginatedResponse<Payment>>;
    /** Create a new payment. */
    create(data: CreatePaymentRequest): Promise<ApiResponse<{
        id: number;
        payment_url: string;
    }>>;
    /** Get detailed information about a specific payment. */
    get(id: number): Promise<ApiResponse<PaymentDetail>>;
    /** Request a refund for a payment. */
    refund(id: number): Promise<ApiResponse<{
        success: boolean;
        message: string;
    }>>;
    /** Get receipts for a specific payment. */
    getReceipts(id: number): Promise<ApiResponse<{
        items: Receipt[];
    }>>;
}
//# sourceMappingURL=payments.d.ts.map