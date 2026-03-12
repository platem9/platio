import type { WebhookPayload } from './models/index.js';
/**
 * Helper class for parsing and validating Platio webhook payloads.
 */
export declare class WebhookHandler {
    /**
     * Parse a webhook payload from a raw body string, Buffer, or object.
     *
     * @throws {PlatioError} If the body cannot be parsed or is invalid.
     */
    parse(body: string | Buffer | object): WebhookPayload;
    /**
     * Parse a webhook from an Express-like request object.
     *
     * If `req.body` is already parsed (middleware), it will be used directly.
     */
    parseFromRequest(req: {
        body: unknown;
    }): WebhookPayload;
    /** Check if the webhook payload indicates a successful payment. */
    isSuccess(payload: WebhookPayload): boolean;
    /** Check if the webhook payload indicates a canceled payment. */
    isCanceled(payload: WebhookPayload): boolean;
    private validate;
}
//# sourceMappingURL=webhook.d.ts.map