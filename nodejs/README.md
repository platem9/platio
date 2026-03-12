# @platio/sdk

Node.js SDK для работы с [Platio API v3](https://platio.by).

## Требования

- **Node.js** ≥ 18.0.0
- **TypeScript** ≥ 5.0 (опционально, SDK поставляется с типами)

## Установка

```bash
npm install @platio/sdk
```

## Быстрый старт

```typescript
import { PlatioClient } from '@platio/sdk';

const client = new PlatioClient({
  token: 'your-api-token', // Токен из личного кабинета Platio
});

// Получить список магазинов
const { data: shops } = await client.shops.list();
console.log(shops);
```

## Конфигурация

```typescript
import { PlatioClient } from '@platio/sdk';

const client = new PlatioClient({
  token: 'your-api-token',         // Обязательный
  baseUrl: 'https://platio.by/api/v3', // По умолчанию
  timeout: 30000,                      // Таймаут в мс (по умолчанию 30с)
});
```

## Примеры использования

### Магазины

```typescript
// Список магазинов
const { data: shops } = await client.shops.list();

// Обновить настройки уведомлений о платежах
await client.shops.updatePaymentSettings(1, {
  callback_payment_url: 'https://example.com/callback/payment',
  callback_events: {
    payment_succeeded: true,
    payment_canceled: true,
    refund_succeeded: true,
    refund_canceled: false,
  },
});

// Обновить настройки уведомлений о выплатах
await client.shops.updatePayoutSettings(1, {
  callback_payout_url: 'https://example.com/callback/payout',
  callback_events: {
    payout_succeeded: true,
    payout_canceled: true,
    payout_pending: true,
    payout_failed: true,
  },
});
```

### Балансы

```typescript
const { data: balances } = await client.balances.getByShop(1);
for (const b of balances) {
  console.log(`${b.currency}: ${b.available} (hold: ${b.hold})`);
}
```

### Платежи

```typescript
// Список платежей с фильтрами
const payments = await client.payments.list({
  shop_id: 1,
  status: 3,
  date_from: '2026-01-01',
  date_to: '2026-03-12',
  per_page: 50,
});

// Создать платёж
const { data: created } = await client.payments.create({
  shop_id: 1,
  amount: 1500.00,
  currency: 'rub',
  description: 'Оплата заказа №123',
  client: 'client@email.com',
  external_id: 'order-123',
  items: [
    {
      description: 'Товар 1',
      quantity: 2,
      price: 750.00,
      vat_code: 1,
      payment_subject: 1,
      payment_mode: 1,
    },
  ],
});
console.log(`Payment URL: ${created.payment_url}`);

// Детали платежа
const { data: detail } = await client.payments.get(123);

// Возврат платежа
await client.payments.refund(123);

// Чеки по платежу
const { data: receipts } = await client.payments.getReceipts(123);
```

### Выплаты

```typescript
// Список выплат
const payouts = await client.payouts.list({
  shop_id: 1,
  status: 2,
  per_page: 20,
});

// Создать выплату
const { data: payout } = await client.payouts.create({
  shop_id: 1,
  amount: 50000,
  currency: 'rub',
  bic: '044525225',
  inn: '7707083893',
  bank_name: 'Сбербанк',
  recipient: 'ООО Ромашка',
  payment_account: '40702810900000001234',
});
console.log(`Payout ID: ${payout.id}`);

// Детали выплаты
const { data: payoutDetail } = await client.payouts.get(45);
```

### Статистика

```typescript
// Общая статистика (KPI, график, выводы)
const { data: stats } = await client.statistics.get({
  shop_id: 1,
  date_from: '2026-01-01',
  date_to: '2026-03-12',
  group_by: 'day',
  timezone: 'Europe/Moscow',
});
console.log(`Turnover: ${stats.kpi.turnover}`);
console.log(`Conversion: ${stats.kpi.conversion_rate}%`);

// Разбивка по статусам и методам
const { data: breakdown } = await client.statistics.breakdown({
  shop_id: 1,
  date_from: '2026-01-01',
  date_to: '2026-03-12',
});
```

### Уведомления

```typescript
// Список уведомлений (только непрочитанные)
const { data } = await client.notifications.list({
  unread_only: true,
  per_page: 10,
});
for (const n of data.items) {
  console.log(`[${n.created_at}] ${n.user_text}`);
}

// Отметить как прочитанное
await client.notifications.markAsRead('9a789c0b-1234-5678-90ab-cdef12345678');
```

## Обработка Webhook

Platio отправляет POST-запросы с JSON на callback URL при изменении статуса платежа.

```typescript
import { WebhookHandler } from '@platio/sdk';

const webhook = new WebhookHandler();

// Из строки
const payload = webhook.parse(requestBody);

// Проверка статуса
if (webhook.isSuccess(payload)) {
  console.log(`Payment ${payload.id} succeeded, amount: ${payload.amount}`);
}

if (webhook.isCanceled(payload)) {
  console.log(`Payment ${payload.id} was canceled`);
}
```

### Интеграция с Express

```typescript
import express from 'express';
import { WebhookHandler } from '@platio/sdk';

const app = express();
const webhook = new WebhookHandler();

app.post('/webhook/payment', express.json(), (req, res) => {
  try {
    const payload = webhook.parseFromRequest(req);

    if (webhook.isSuccess(payload)) {
      // Обработка успешного платежа
      console.log(`Payment ${payload.uuid} succeeded: ${payload.amount} ${payload.currency}`);
    } else if (webhook.isCanceled(payload)) {
      // Обработка отмены
      console.log(`Payment ${payload.uuid} canceled`);
    }

    res.status(200).json({ received: true });
  } catch (error) {
    console.error('Webhook error:', error);
    res.status(400).json({ error: 'Invalid webhook payload' });
  }
});

app.listen(3000);
```

## Обработка ошибок

```typescript
import {
  PlatioClient,
  AuthenticationError,
  ValidationError,
  NotFoundError,
  ApiError,
} from '@platio/sdk';

const client = new PlatioClient({ token: 'your-token' });

try {
  await client.payments.create({
    shop_id: 1,
    amount: 1500,
    currency: 'rub',
    description: 'Test',
  });
} catch (error) {
  if (error instanceof AuthenticationError) {
    // 401 — невалидный токен
    console.error('Auth error:', error.message);
  } else if (error instanceof ValidationError) {
    // 422 — ошибка валидации
    console.error('Validation errors:', error.errors);
    // error.errors: { field: ['error message', ...], ... }
  } else if (error instanceof NotFoundError) {
    // 404 — ресурс не найден
    console.error('Not found:', error.message);
  } else if (error instanceof ApiError) {
    // Другие HTTP ошибки
    console.error(`API error ${error.statusCode}:`, error.message);
  }
}
```

## Иерархия ошибок

```
Error
└── PlatioError
    └── ApiError (statusCode, response)
        ├── AuthenticationError (401)
        ├── ValidationError (422, errors)
        └── NotFoundError (404)
```

## Лицензия

MIT
