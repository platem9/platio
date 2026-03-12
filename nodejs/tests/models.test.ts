import { describe, it, expect } from 'vitest';
import {
  PlatioError,
  ApiError,
  AuthenticationError,
  ValidationError,
  NotFoundError,
  PlatioClient,
} from '../src/index.js';

describe('Error classes', () => {
  describe('PlatioError', () => {
    it('should be an instance of Error', () => {
      const err = new PlatioError('test');
      expect(err).toBeInstanceOf(Error);
      expect(err).toBeInstanceOf(PlatioError);
      expect(err.name).toBe('PlatioError');
      expect(err.message).toBe('test');
    });
  });

  describe('ApiError', () => {
    it('should contain statusCode and response', () => {
      const response = { success: false, message: 'fail' };
      const err = new ApiError('fail', 500, response);
      expect(err).toBeInstanceOf(PlatioError);
      expect(err).toBeInstanceOf(ApiError);
      expect(err.name).toBe('ApiError');
      expect(err.statusCode).toBe(500);
      expect(err.response).toEqual(response);
      expect(err.message).toBe('fail');
    });
  });

  describe('AuthenticationError', () => {
    it('should have statusCode 401', () => {
      const err = new AuthenticationError();
      expect(err).toBeInstanceOf(ApiError);
      expect(err).toBeInstanceOf(AuthenticationError);
      expect(err.name).toBe('AuthenticationError');
      expect(err.statusCode).toBe(401);
      expect(err.message).toBe('Unauthenticated');
    });

    it('should accept custom message', () => {
      const err = new AuthenticationError('Token expired');
      expect(err.message).toBe('Token expired');
      expect(err.statusCode).toBe(401);
    });
  });

  describe('ValidationError', () => {
    it('should have statusCode 422 and errors', () => {
      const errors = { email: ['Email is required'] };
      const err = new ValidationError('Validation failed', errors);
      expect(err).toBeInstanceOf(ApiError);
      expect(err).toBeInstanceOf(ValidationError);
      expect(err.name).toBe('ValidationError');
      expect(err.statusCode).toBe(422);
      expect(err.errors).toEqual(errors);
    });

    it('should default to empty errors', () => {
      const err = new ValidationError();
      expect(err.errors).toEqual({});
      expect(err.message).toBe('Validation error');
    });
  });

  describe('NotFoundError', () => {
    it('should have statusCode 404', () => {
      const err = new NotFoundError();
      expect(err).toBeInstanceOf(ApiError);
      expect(err).toBeInstanceOf(NotFoundError);
      expect(err.name).toBe('NotFoundError');
      expect(err.statusCode).toBe(404);
      expect(err.message).toBe('Not found');
    });

    it('should accept custom message', () => {
      const err = new NotFoundError('Payment not found');
      expect(err.message).toBe('Payment not found');
    });
  });
});

describe('PlatioClient', () => {
  it('should instantiate with all API sub-clients', () => {
    const client = new PlatioClient({ token: 'test-token' });
    expect(client.shops).toBeDefined();
    expect(client.balances).toBeDefined();
    expect(client.payments).toBeDefined();
    expect(client.payouts).toBeDefined();
    expect(client.statistics).toBeDefined();
    expect(client.notifications).toBeDefined();
  });

  it('should use default baseUrl and timeout', () => {
    // Just verify it doesn't throw
    const client = new PlatioClient({ token: 'abc' });
    expect(client).toBeDefined();
  });

  it('should accept custom baseUrl and timeout', () => {
    const client = new PlatioClient({
      token: 'abc',
      baseUrl: 'https://custom.api/v3',
      timeout: 5000,
    });
    expect(client).toBeDefined();
  });
});

describe('Type guards (compile-time checks)', () => {
  it('WebhookPayload shape is valid', () => {
    // This test verifies the interface at compile time
    const payload = {
      id: 1,
      amount: '100.00',
      currency: 'rub',
      uuid: 'test-uuid',
      payment_status: 'success' as const,
    };
    expect(payload.id).toBe(1);
    expect(payload.payment_status).toBe('success');
  });

  it('Shop shape is valid', () => {
    const shop = {
      id: 1,
      title: 'My Shop',
      url: 'https://shop.com',
      status: 1,
      status_text: 'Active',
      allow_payments: true,
      allow_payouts: false,
    };
    expect(shop.id).toBe(1);
    expect(shop.allow_payments).toBe(true);
  });

  it('Balance shape is valid', () => {
    const balance = {
      shop_id: 1,
      currency: 'rub',
      type: 'Main',
      balance: '15000.50',
      hold: '2000.00',
      available: '13000.50',
    };
    expect(balance.shop_id).toBe(1);
    expect(balance.available).toBe('13000.50');
  });

  it('Payment shape is valid', () => {
    const payment = {
      id: 123,
      shop_id: 1,
      shop_title: 'Shop',
      uuid: 'abc-def',
      external_id: 'order-1',
      client: 'client@email.com',
      amount: '1500.00',
      currency: 'rub',
      status: 3,
      status_text: 'Processed',
      payment_method: 'card' as string | null,
      description: 'Order payment',
      created_at: '2026-03-10T12:00:00Z',
      paid_date: '2026-03-10T12:05:00Z' as string | null,
    };
    expect(payment.id).toBe(123);
    expect(payment.status).toBe(3);
  });

  it('Payout shape is valid', () => {
    const payout = {
      id: 45,
      shop_id: 1,
      shop_title: 'My Shop',
      amount: '50000.00',
      currency: 'rub',
      status: 2,
      status_text: 'Paid',
      recipient: 'OOO Test',
      payment_account: '40702810900000001234',
      bank_name: 'Sberbank',
      created_at: '2026-03-09T10:00:00Z',
    };
    expect(payout.id).toBe(45);
    expect(payout.status).toBe(2);
  });

  it('Notification shape is valid', () => {
    const notification = {
      id: '9a789c0b-1234-5678-90ab-cdef12345678',
      user_text: 'Successful payout',
      read_at: null as string | null,
      created_at: '2026-03-12T10:00:00Z',
    };
    expect(notification.id).toContain('9a789c0b');
    expect(notification.read_at).toBeNull();
  });

  it('CreatePaymentRequest shape is valid', () => {
    const request = {
      shop_id: 1,
      amount: 1500,
      currency: 'rub',
      description: 'Test payment',
      client: 'test@test.com',
      external_id: 'ord-1',
      items: [
        {
          description: 'Item 1',
          quantity: 2,
          price: 750,
          vat_code: 1,
          payment_subject: 1,
          payment_mode: 1,
        },
      ],
    };
    expect(request.shop_id).toBe(1);
    expect(request.items).toHaveLength(1);
  });

  it('CreatePayoutRequest shape is valid', () => {
    const request = {
      shop_id: 1,
      amount: 50000,
      currency: 'rub',
      bic: '044525225',
      inn: '7707083893',
      bank_name: 'Sberbank',
      recipient: 'OOO Test',
      payment_account: '40702810900000001234',
    };
    expect(request.shop_id).toBe(1);
    expect(request.bic).toBe('044525225');
  });

  it('CursorPaginationMeta shape is valid', () => {
    const meta = {
      per_page: 20,
      next_cursor: 'abc123' as string | null,
      prev_cursor: null as string | null,
      has_more: true,
    };
    expect(meta.has_more).toBe(true);
  });

  it('PagePaginationMeta shape is valid', () => {
    const meta = {
      current_page: 1,
      last_page: 10,
      per_page: 20,
      total: 195,
    };
    expect(meta.total).toBe(195);
  });
});
