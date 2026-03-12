import { describe, it, expect } from 'vitest';
import { WebhookHandler, PlatioError } from '../src/index.js';
import type { WebhookPayload } from '../src/index.js';

describe('WebhookHandler', () => {
  const handler = new WebhookHandler();

  const validPayload: WebhookPayload = {
    id: 123,
    amount: '1500.00',
    currency: 'rub',
    uuid: 'order-123',
    payment_status: 'success',
  };

  describe('parse()', () => {
    it('should parse a valid JSON string', () => {
      const result = handler.parse(JSON.stringify(validPayload));
      expect(result).toEqual(validPayload);
    });

    it('should parse a valid object', () => {
      const result = handler.parse({ ...validPayload });
      expect(result).toEqual(validPayload);
    });

    it('should parse a Buffer', () => {
      const buf = Buffer.from(JSON.stringify(validPayload), 'utf-8');
      const result = handler.parse(buf);
      expect(result).toEqual(validPayload);
    });

    it('should throw on invalid JSON string', () => {
      expect(() => handler.parse('not-json')).toThrow(PlatioError);
      expect(() => handler.parse('not-json')).toThrow('failed to parse JSON');
    });

    it('should throw on missing id', () => {
      const bad = { ...validPayload, id: undefined } as unknown;
      expect(() => handler.parse(bad as object)).toThrow('"id" must be a number');
    });

    it('should throw on missing amount', () => {
      const bad = { ...validPayload, amount: 123 } as unknown;
      expect(() => handler.parse(bad as object)).toThrow('"amount" must be a string');
    });

    it('should throw on missing currency', () => {
      const bad = { ...validPayload, currency: undefined } as unknown;
      expect(() => handler.parse(bad as object)).toThrow('"currency" must be a string');
    });

    it('should throw on missing uuid', () => {
      const bad = { ...validPayload, uuid: undefined } as unknown;
      expect(() => handler.parse(bad as object)).toThrow('"uuid" must be a string');
    });

    it('should throw on invalid payment_status', () => {
      const bad = { ...validPayload, payment_status: 'invalid' } as unknown;
      expect(() => handler.parse(bad as object)).toThrow(
        '"payment_status" must be "success" or "cancel"',
      );
    });

    it('should accept cancel as payment_status', () => {
      const cancelPayload = { ...validPayload, payment_status: 'cancel' };
      const result = handler.parse(cancelPayload);
      expect(result.payment_status).toBe('cancel');
    });
  });

  describe('isSuccess()', () => {
    it('should return true for success status', () => {
      expect(handler.isSuccess(validPayload)).toBe(true);
    });

    it('should return false for cancel status', () => {
      expect(
        handler.isSuccess({ ...validPayload, payment_status: 'cancel' }),
      ).toBe(false);
    });
  });

  describe('isCanceled()', () => {
    it('should return true for cancel status', () => {
      expect(
        handler.isCanceled({ ...validPayload, payment_status: 'cancel' }),
      ).toBe(true);
    });

    it('should return false for success status', () => {
      expect(handler.isCanceled(validPayload)).toBe(false);
    });
  });

  describe('parseFromRequest()', () => {
    it('should parse from Express-like request with parsed body', () => {
      const req = { body: { ...validPayload } };
      const result = handler.parseFromRequest(req);
      expect(result).toEqual(validPayload);
    });

    it('should parse from Express-like request with string body', () => {
      const req = { body: JSON.stringify(validPayload) };
      const result = handler.parseFromRequest(req);
      expect(result).toEqual(validPayload);
    });

    it('should parse from Express-like request with Buffer body', () => {
      const req = { body: Buffer.from(JSON.stringify(validPayload)) };
      const result = handler.parseFromRequest(req);
      expect(result).toEqual(validPayload);
    });

    it('should throw on null body', () => {
      const req = { body: null };
      expect(() => handler.parseFromRequest(req)).toThrow('Request body is empty');
    });

    it('should throw on undefined body', () => {
      const req = { body: undefined };
      expect(() => handler.parseFromRequest(req)).toThrow('Request body is empty');
    });
  });
});
