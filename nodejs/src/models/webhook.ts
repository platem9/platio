/** Webhook payload received on callback URL. */
export interface WebhookPayload {
  id: number;
  amount: string;
  currency: string;
  uuid: string;
  payment_status: 'success' | 'cancel';
}
