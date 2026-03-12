import { PlatioError } from './errors.js';
/**
 * Helper class for parsing and validating Platio webhook payloads.
 */
export class WebhookHandler {
    /**
     * Parse a webhook payload from a raw body string, Buffer, or object.
     *
     * @throws {PlatioError} If the body cannot be parsed or is invalid.
     */
    parse(body) {
        let data;
        if (typeof body === 'string') {
            try {
                data = JSON.parse(body);
            }
            catch {
                throw new PlatioError('Invalid webhook payload: failed to parse JSON');
            }
        }
        else if (Buffer.isBuffer(body)) {
            try {
                data = JSON.parse(body.toString('utf-8'));
            }
            catch {
                throw new PlatioError('Invalid webhook payload: failed to parse JSON');
            }
        }
        else {
            data = body;
        }
        this.validate(data);
        return data;
    }
    /**
     * Parse a webhook from an Express-like request object.
     *
     * If `req.body` is already parsed (middleware), it will be used directly.
     */
    parseFromRequest(req) {
        if (req.body === undefined || req.body === null) {
            throw new PlatioError('Request body is empty');
        }
        return this.parse(typeof req.body === 'string' || Buffer.isBuffer(req.body)
            ? req.body
            : req.body);
    }
    /** Check if the webhook payload indicates a successful payment. */
    isSuccess(payload) {
        return payload.payment_status === 'success';
    }
    /** Check if the webhook payload indicates a canceled payment. */
    isCanceled(payload) {
        return payload.payment_status === 'cancel';
    }
    // ── private helpers ──────────────────────────────────────────────
    validate(data) {
        if (typeof data !== 'object' || data === null) {
            throw new PlatioError('Invalid webhook payload: expected an object');
        }
        const obj = data;
        if (typeof obj.id !== 'number') {
            throw new PlatioError('Invalid webhook payload: "id" must be a number');
        }
        if (typeof obj.amount !== 'string') {
            throw new PlatioError('Invalid webhook payload: "amount" must be a string');
        }
        if (typeof obj.currency !== 'string') {
            throw new PlatioError('Invalid webhook payload: "currency" must be a string');
        }
        if (typeof obj.uuid !== 'string') {
            throw new PlatioError('Invalid webhook payload: "uuid" must be a string');
        }
        if (obj.payment_status !== 'success' && obj.payment_status !== 'cancel') {
            throw new PlatioError('Invalid webhook payload: "payment_status" must be "success" or "cancel"');
        }
    }
}
//# sourceMappingURL=webhook.js.map