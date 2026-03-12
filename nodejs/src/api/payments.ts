import type { HttpClient } from '../http-client.js';
import type {
  Payment,
  PaymentDetail,
  Receipt,
  CreatePaymentRequest,
  PaymentFilters,
  ApiResponse,
  PaginatedResponse,
} from '../models/index.js';

/**
 * API methods for payments.
 */
export class PaymentsApi {
  constructor(private readonly httpClient: HttpClient) {}

  /** List payments with optional filters and pagination. */
  async list(
    filters?: PaymentFilters,
  ): Promise<PaginatedResponse<Payment>> {
    return this.httpClient.get<PaginatedResponse<Payment>>(
      '/payments',
      filters as Record<string, unknown> | undefined,
    );
  }

  /** Create a new payment. */
  async create(
    data: CreatePaymentRequest,
  ): Promise<ApiResponse<{ id: number; payment_url: string }>> {
    return this.httpClient.post('/payments', data);
  }

  /** Get detailed information about a specific payment. */
  async get(id: number): Promise<ApiResponse<PaymentDetail>> {
    return this.httpClient.get<ApiResponse<PaymentDetail>>(
      `/payments/${id}`,
    );
  }

  /** Request a refund for a payment. */
  async refund(
    id: number,
  ): Promise<ApiResponse<{ success: boolean; message: string }>> {
    return this.httpClient.put(`/payments/${id}`);
  }

  /** Get receipts for a specific payment. */
  async getReceipts(
    id: number,
  ): Promise<ApiResponse<{ items: Receipt[] }>> {
    return this.httpClient.get<ApiResponse<{ items: Receipt[] }>>(
      `/payments/${id}/receipt`,
    );
  }
}
