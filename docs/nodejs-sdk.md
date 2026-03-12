# Node.js SDK — Platio

Node.js SDK для работы с [Platio API v3](https://platio.by/api/v3). Написан на TypeScript с полной типизацией.

## Требования

- **Node.js** ≥ 18.0.0
- **TypeScript** ≥ 5.0 (опционально — SDK поставляется с типами)

## Установка

```bash
npm install @platio/sdk
```

## Конфигурация

```typescript
import { PlatioClient } from '@platio/sdk';

// Базовая инициализация
const client = new PlatioClient({
  token: 'your-api-token',
});

// С кастомными параметрами
const client = new PlatioClient({
  token: 'your-api-token',
  baseUrl: 'https://platio.by/api/v3', // по умолчанию
  timeout: 60000,                       // в мс, по умолчанию 30000
});
```

| Параметр | Тип | По умолчанию | Описание |
|----------|-----|-------------|----------|
| `token` | string | — | Bearer-токен из ЛК Platio (обязательный) |
| `baseUrl` | string | `https://platio.by/api/v3` | Базовый URL API |
| `timeout` | number | `30000` | Таймаут HTTP-запроса в миллисекундах |

---

## Магазины (Shops)

### Список магазинов

```typescript
const { data: shops } = await client.shops.list();

for (const shop of shops) {
  console.log(`#${shop.id}: ${shop.title} (${shop.status_text})`);
}
```

### Настройки уведомлений о платежах

```typescript
await client.shops.updatePaymentSettings(1, {
  callback_payment_url: 'https://example.com/callback/payment',
  callback_events: {
    payment_succeeded: true,
    payment_canceled: true,
    refund_succeeded: true,
    refund_canceled: false,
  },
});
```

### Настройки уведомлений о выплатах

```typescript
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

---

## Балансы (Balances)

```typescript
const { data: balances } = await client.balances.getByShop(1);

for (const b of balances) {
  console.log(`${b.currency}: баланс ${b.balance}, доступно ${b.available}, холд ${b.hold}`);
}
```

---

## Платежи (Payments)

### Список платежей

```typescript
const payments = await client.payments.list({
  shop_id: 1,
  status: 3,
  date_from: '2026-01-01',
  date_to: '2026-01-31',
  payment_method: 'card',
  per_page: 50,
  pagination_type: 'page',
  page: 1,
});

for (const p of payments.data) {
  console.log(`Платёж #${p.id}: ${p.amount} ${p.currency} — ${p.status_text}`);
}
```

### Создание платежа

```typescript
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

console.log(`Payment ID: ${created.id}`);
console.log(`Payment URL: ${created.payment_url}`);
```

### Информация о платеже

```typescript
const { data: detail } = await client.payments.get(123);

console.log(`Статус: ${detail.status_text}`);
console.log(`Сумма: ${detail.amount} ${detail.currency}`);
console.log(`Комиссия: ${detail.commission}`);
```

### Возврат платежа

```typescript
await client.payments.refund(123);
```

### Чеки по платежу

```typescript
const { data: receipts } = await client.payments.getReceipts(123);

for (const r of receipts) {
  console.log(`Чек #${r.id}: ${r.type} — ${r.status}`);
}
```

---

## Выплаты (Payouts)

### Список выплат

```typescript
const payouts = await client.payouts.list({
  shop_id: 1,
  status: 2,
  per_page: 20,
});

for (const p of payouts.data) {
  console.log(`Выплата #${p.id}: ${p.amount} ${p.currency} — ${p.status_text}`);
}
```

### Создание выплаты

```typescript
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
```

### Информация о выплате

```typescript
const { data: payoutDetail } = await client.payouts.get(45);
console.log(`Статус: ${payoutDetail.status_text}, Получатель: ${payoutDetail.recipient}`);
```

---

## Статистика (Statistics)

### Общая статистика

```typescript
const { data: stats } = await client.statistics.get({
  shop_id: 1,
  date_from: '2026-01-01',
  date_to: '2026-01-31',
  group_by: 'day',
  timezone: 'Europe/Moscow',
});

console.log(`Оборот: ${stats.kpi.turnover}`);
console.log(`Доход: ${stats.kpi.income}`);
console.log(`Средний чек: ${stats.kpi.average_check}`);
console.log(`Конверсия: ${stats.kpi.conversion_rate}%`);

for (const day of stats.daily_stats) {
  console.log(`${day.date}: ${day.processed_count} платежей на сумму ${day.total_amount}`);
}
```

### Разбивка статистики

```typescript
const { data: breakdown } = await client.statistics.breakdown({
  shop_id: 1,
  date_from: '2026-01-01',
  date_to: '2026-01-31',
});

for (const item of breakdown.by_status) {
  console.log(`${item.label}: ${item.count} платежей, ${item.amount} руб.`);
}

for (const item of breakdown.by_method) {
  console.log(`${item.label}: ${item.count} платежей, ${item.amount} руб.`);
}
```

---

## Уведомления (Notifications)

### Список уведомлений

```typescript
const { data } = await client.notifications.list({
  unread_only: true,
  per_page: 10,
});

for (const n of data.items) {
  console.log(`[${n.created_at}] ${n.user_text}`);
}
```

### Отметка как прочитанного

```typescript
await client.notifications.markAsRead('9a789c0b-1234-5678-90ab-cdef12345678');
```

---

## Обработка Webhook

### Базовый парсинг

```typescript
import { WebhookHandler } from '@platio/sdk';

const webhook = new WebhookHandler();

const payload = webhook.parse(requestBody);

if (webhook.isSuccess(payload)) {
  console.log(`Платёж ${payload.id} успешен: ${payload.amount} ${payload.currency}`);
}

if (webhook.isCanceled(payload)) {
  console.log(`Платёж ${payload.id} отменён`);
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
      console.log(`Платёж ${payload.uuid} на ${payload.amount} ${payload.currency} успешен`);
      // await updateOrderStatus(payload.uuid, 'paid');
    } else if (webhook.isCanceled(payload)) {
      // Обработка отмены
      console.log(`Платёж ${payload.uuid} отменён`);
      // await updateOrderStatus(payload.uuid, 'canceled');
    }

    res.status(200).json({ received: true });
  } catch (error) {
    console.error('Webhook error:', error);
    res.status(400).json({ error: 'Invalid webhook payload' });
  }
});

app.listen(3000);
```

> Подробнее о webhook см. [Webhook документацию](webhook.md).

---

## Обработка ошибок

```typescript
import {
  PlatioClient,
  AuthenticationError,
  ValidationError,
  NotFoundError,
  ApiError,
} from '@platio/sdk';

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

**Иерархия ошибок**:

```
Error
└── PlatioError
    └── ApiError (statusCode, response)
        ├── AuthenticationError (401)
        ├── ValidationError (422, errors)
        └── NotFoundError (404)
```

---

## См. также

- [Обзор](overview.md) — архитектура и общие принципы
- [API Reference](api-reference.md) — полный справочник эндпоинтов
- [Webhook](webhook.md) — обработка уведомлений
- [Исходный код Node.js SDK](../nodejs/)
