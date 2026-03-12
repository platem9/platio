/** Payout list item. */
export interface Payout {
    id: number;
    shop_id: number;
    shop_title: string;
    amount: string;
    currency: string;
    status: number;
    status_text: string;
    recipient: string;
    payment_account: string;
    bank_name: string;
    created_at: string;
}
/** Detailed payout entity (extends Payout). */
export interface PayoutDetail extends Payout {
    bic: string;
    inn: string;
    payment_purpose: string;
    commission: string | null;
    paid_date: string | null;
}
/** Request body for creating a payout. */
export interface CreatePayoutRequest {
    shop_id: number;
    amount: number;
    currency: string;
    bic: string;
    inn: string;
    bank_name: string;
    recipient: string;
    payment_account: string;
}
/** Filters for listing payouts. */
export interface PayoutFilters {
    shop_id?: number;
    status?: number;
    date_from?: string;
    date_to?: string;
    search?: string;
    per_page?: number;
    pagination_type?: 'cursor' | 'page';
    page?: number;
    cursor?: string;
}
//# sourceMappingURL=payout.d.ts.map