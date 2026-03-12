/** Shop entity. */
export interface Shop {
    id: number;
    title: string;
    url: string;
    status: number;
    status_text: string;
    allow_payments: boolean;
    allow_payouts: boolean;
}
/** Request to update payment notification settings. */
export interface UpdatePaymentSettingsRequest {
    callback_payment_url?: string;
    callback_events?: {
        payment_canceled?: boolean;
        payment_succeeded?: boolean;
        refund_canceled?: boolean;
        refund_succeeded?: boolean;
    };
}
/** Request to update payout notification settings. */
export interface UpdatePayoutSettingsRequest {
    callback_payout_url?: string;
    callback_events?: {
        payout_canceled?: boolean;
        payout_succeeded?: boolean;
        payout_pending?: boolean;
        payout_failed?: boolean;
    };
}
//# sourceMappingURL=shop.d.ts.map