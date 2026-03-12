/** Payment list item. */
export interface Payment {
    id: number;
    shop_id: number;
    shop_title: string;
    uuid: string;
    external_id: string;
    client: string;
    amount: string;
    currency: string;
    status: number;
    status_text: string;
    payment_method: string | null;
    description: string;
    created_at: string;
    paid_date: string | null;
}
/** Detailed payment entity (extends Payment). */
export interface PaymentDetail extends Payment {
    commission: string | null;
    card_brand: string | null;
    card_number: string | null;
    website_url: string | null;
    hold_time: number | null;
    language: string;
    representation_type: number | null;
    items: PaymentItem[];
    receipts: Receipt[];
}
/** Line item inside a payment. */
export interface PaymentItem {
    id: number;
    description: string;
    quantity: number;
    price: number;
    vat_code: number;
    payment_subject: number;
    payment_mode: number;
}
/** Fiscal receipt. */
export interface Receipt {
    id: number;
    type: string;
    status: string;
    created_at: string;
}
/** Request body for creating a payment. */
export interface CreatePaymentRequest {
    shop_id: number;
    amount: number;
    currency: string;
    description: string;
    client?: string;
    external_id?: string;
    website_url?: string;
    hold_time?: number | null;
    language?: string;
    representation_type?: number;
    expires_at?: string | null;
    items?: CreatePaymentItem[];
}
/** Line item for creating a payment. */
export interface CreatePaymentItem {
    description: string;
    quantity: number;
    price: number;
    vat_code: number;
    payment_subject: number;
    payment_mode: number;
    measurement_unit?: number | null;
}
/** Filters for listing payments. */
export interface PaymentFilters {
    shop_id?: number;
    status?: number;
    date_from?: string;
    date_to?: string;
    search?: string;
    payment_method?: string;
    amount_from?: number;
    amount_to?: number;
    per_page?: number;
    pagination_type?: 'cursor' | 'page';
    page?: number;
    cursor?: string;
}
//# sourceMappingURL=payment.d.ts.map