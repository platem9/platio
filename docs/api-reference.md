# API Reference — Platio API v3

**Base URL**: `https://platio.by/api/v3`

Все запросы (кроме Auth) требуют заголовок:

```
Authorization: Bearer {token}
```

---

## Содержание

- [Магазины (Shops)](#магазины-shops)
- [Балансы (Balances)](#балансы-balances)
- [Платежи (Payments)](#платежи-payments)
- [Выплаты (Payouts)](#выплаты-payouts)
- [Статистика (Statistics)](#статистика-statistics)
- [Уведомления (Notifications)](#уведомления-notifications)
- [Коды ошибок](#коды-ошибок)

---

## Полная таблица эндпоинтов

| # | Метод | Эндпоинт | Описание |
|---|-------|----------|----------|
| 1 | `GET` | `/shops` | Список магазинов |
| 2 | `PUT` | `/shops/{shopId}/payment-settings` | Настройки уведомлений о платежах |
| 3 | `PUT` | `/shops/{shopId}/payout-settings` | Настройки уведомлений о выплатах |
| 4 | `GET` | `/shops/{shopId}/balances` | Балансы магазина |
| 5 | `GET` | `/payments` | Список платежей (с фильтрами и пагинацией) |
| 6 | `POST` | `/payments` | Создание платежа |
| 7 | `GET` | `/payments/{id}` | Детали платежа |
| 8 | `PUT` | `/payments/{id}` | Оформление возврата |
| 9 | `GET` | `/payments/{id}/receipt` | Чеки по платежу |
| 10 | `GET` | `/payouts` | Список выплат (с фильтрами и пагинацией) |
| 11 | `POST` | `/payouts` | Создание выплаты |
| 12 | `GET` | `/payouts/{id}` | Детали выплаты |
| 13 | `GET` | `/statistics` | Общая статистика (KPI, графики, выводы) |
| 14 | `GET` | `/statistics/breakdown` | Разбивка статистики по статусам и методам |
| 15 | `GET` | `/notifications` | Список уведомлений |
| 16 | `PUT` | `/notifications/{id}/read` | Пометить уведомление как прочитанное |

---

## Магазины (Shops)

### GET /shops

Возвращает список магазинов текущего пользователя.

**Ответ** `200`:

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Мой магазин",
      "url": "https://myshop.com",
      "status": 1,
      "status_text": "Работает",
      "allow_payments": true,
      "allow_payouts": true
    }
  ]
}
```

**Поля ответа**:

| Поле | Тип | Описание |
|------|-----|----------|
| `id` | integer | ID магазина |
| `title` | string | Название магазина |
| `url` | string | URL сайта магазина |
| `status` | integer | Статус (0 — неактивен, 1 — работает, 2 — заблокирован) |
| `status_text` | string | Текстовое описание статуса |
| `allow_payments` | boolean | Разрешён ли приём платежей |
| `allow_payouts` | boolean | Разрешены ли выплаты |

---

### PUT /shops/{shopId}/payment-settings

Обновление URL и событий для уведомлений о платежах.

**Параметры пути**:

| Параметр | Тип | Описание |
|----------|-----|----------|
| `shopId` | integer | ID магазина |

**Тело запроса**:

```json
{
  "callback_payment_url": "https://example.com/callback/payment",
  "callback_events": {
    "payment_canceled": true,
    "payment_succeeded": true,
    "refund_canceled": true,
    "refund_succeeded": true
  }
}
```

| Поле | Тип | Описание |
|------|-----|----------|
| `callback_payment_url` | string | URL для webhook-уведомлений о платежах |
| `callback_events.payment_canceled` | boolean | Уведомлять об отмене платежа |
| `callback_events.payment_succeeded` | boolean | Уведомлять об успешном платеже |
| `callback_events.refund_canceled` | boolean | Уведомлять об отмене возврата |
| `callback_events.refund_succeeded` | boolean | Уведомлять об успешном возврате |

**Ответ** `200`:

```json
{
  "success": true,
  "message": "Операция успешно выполнена"
}
```

---

### PUT /shops/{shopId}/payout-settings

Обновление URL и событий для уведомлений о выплатах.

**Параметры пути**:

| Параметр | Тип | Описание |
|----------|-----|----------|
| `shopId` | integer | ID магазина |

**Тело запроса**:

```json
{
  "callback_payout_url": "https://example.com/callback/payout",
  "callback_events": {
    "payout_canceled": true,
    "payout_succeeded": true,
    "payout_pending": true,
    "payout_failed": true
  }
}
```

| Поле | Тип | Описание |
|------|-----|----------|
| `callback_payout_url` | string | URL для webhook-уведомлений о выплатах |
| `callback_events.payout_canceled` | boolean | Уведомлять об отмене выплаты |
| `callback_events.payout_succeeded` | boolean | Уведомлять об успешной выплате |
| `callback_events.payout_pending` | boolean | Уведомлять об ожидающей выплате |
| `callback_events.payout_failed` | boolean | Уведомлять о неуспешной выплате |

---

## Балансы (Balances)

### GET /shops/{shopId}/balances

Возвращает балансы для указанного магазина.

**Параметры пути**:

| Параметр | Тип | Описание |
|----------|-----|----------|
| `shopId` | integer | ID магазина |

**Ответ** `200`:

```json
{
  "success": true,
  "data": [
    {
      "shop_id": 1,
      "currency": "rub",
      "type": "Основной",
      "balance": "15000.50",
      "hold": "2000.00",
      "available": "13000.50"
    }
  ]
}
```

| Поле | Тип | Описание |
|------|-----|----------|
| `shop_id` | integer | ID магазина |
| `currency` | string | Валюта баланса |
| `type` | string | Тип баланса |
| `balance` | string | Общий баланс |
| `hold` | string | Сумма в холде |
| `available` | string | Доступная сумма |

---

## Платежи (Payments)

### GET /payments

Возвращает список платежей с фильтрами и пагинацией.

**Параметры запроса**:

| Параметр | Тип | Обязательный | Описание |
|----------|-----|:------------:|----------|
| `shop_id` | integer | ❌ | Фильтр по ID магазина |
| `status` | integer | ❌ | Фильтр по статусу (0–6) |
| `date_from` | string | ❌ | Начало периода (Y-m-d) |
| `date_to` | string | ❌ | Конец периода (Y-m-d) |
| `search` | string | ❌ | Поиск по id, uuid, client, external_id |
| `payment_method` | string | ❌ | Метод оплаты (`sbp`, `card`) |
| `amount_from` | number | ❌ | Сумма от |
| `amount_to` | number | ❌ | Сумма до |
| `per_page` | integer | ❌ | Записей на страницу (1–100, по умолчанию 20) |
| `pagination_type` | string | ❌ | `cursor` (по умолчанию) или `page` |
| `page` | integer | ❌ | Номер страницы (для `page`) |
| `cursor` | string | ❌ | Курсор (для `cursor`) |

**Статусы платежей**:

| Код | Описание |
|-----|----------|
| 0 | Создан |
| 1 | В обработке |
| 2 | Отменен |
| 3 | Обработан (оплачен) |
| 4 | Ошибка |
| 5 | Холд провайдера |
| 6 | Холд |

**Ответ** `200`:

```json
{
  "success": true,
  "data": [
    {
      "id": 123,
      "shop_id": 1,
      "shop_title": "Мой магазин",
      "uuid": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
      "external_id": "order-123",
      "client": "client@email.com",
      "amount": "1500.00",
      "currency": "rub",
      "status": 3,
      "status_text": "Обработан",
      "payment_method": "card",
      "description": "Оплата заказа",
      "created_at": "2026-03-10T12:00:00Z",
      "paid_date": "2026-03-10T12:05:00Z"
    }
  ],
  "meta": {
    "per_page": 20,
    "next_cursor": "eyJpZCI6MTIzfQ",
    "prev_cursor": null,
    "has_more": true
  }
}
```

---

### POST /payments

Создаёт новый платёж и возвращает ссылку на оплату.

**Тело запроса**:

| Поле | Тип | Обязательный | Описание |
|------|-----|:------------:|----------|
| `shop_id` | integer | ✅ | ID магазина |
| `amount` | number | ✅ | Сумма платежа |
| `currency` | string | ✅ | Валюта (`rub`) |
| `description` | string | ✅ | Описание платежа |
| `client` | string | ❌ | Email клиента |
| `external_id` | string | ❌ | Внешний идентификатор (ID заказа) |
| `website_url` | string | ❌ | URL сайта |
| `hold_time` | integer | ❌ | Время холда в минутах |
| `language` | string | ❌ | Язык формы (`ru`, `en`; по умолчанию `ru`) |
| `representation_type` | integer | ❌ | Тип представления: 1 — ссылка, 2 — email, 3 — QR |
| `expires_at` | string | ❌ | Время истечения ссылки (datetime) |
| `items` | array | ❌ | Позиции платежа (для фискального чека) |

**Позиция платежа** (`items[]`):

| Поле | Тип | Обязательный | Описание |
|------|-----|:------------:|----------|
| `description` | string | ✅ | Наименование товара/услуги |
| `quantity` | number | ✅ | Количество |
| `price` | number | ✅ | Цена за единицу |
| `vat_code` | integer | ✅ | Код НДС |
| `payment_subject` | integer | ✅ | Предмет расчёта |
| `payment_mode` | integer | ✅ | Способ расчёта |
| `measurement_unit` | integer | ❌ | Единица измерения |

**Пример запроса**:

```json
{
  "shop_id": 1,
  "amount": 1500.00,
  "currency": "rub",
  "description": "Оплата заказа №123",
  "client": "client@email.com",
  "external_id": "order-123",
  "website_url": "https://myshop.com",
  "language": "ru",
  "items": [
    {
      "description": "Товар 1",
      "quantity": 2,
      "price": 750.00,
      "vat_code": 1,
      "payment_subject": 1,
      "payment_mode": 1
    }
  ]
}
```

**Ответ** `201`:

```json
{
  "success": true,
  "data": {
    "id": 124,
    "payment_url": "https://kassa.wallex.online/payment/a1b2c3d4-e5f6-7890-abcd-ef1234567890"
  }
}
```

---

### GET /payments/{id}

Возвращает детальную информацию о платеже.

**Параметры пути**:

| Параметр | Тип | Описание |
|----------|-----|----------|
| `id` | integer | ID платежа |

**Ответ** `200`:

```json
{
  "success": true,
  "data": {
    "id": 123,
    "shop_id": 1,
    "shop_title": "Мой магазин",
    "uuid": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
    "external_id": "order-123",
    "client": "client@email.com",
    "amount": "1500.00",
    "currency": "rub",
    "status": 3,
    "status_text": "Обработан",
    "payment_method": "card",
    "description": "Оплата заказа",
    "created_at": "2026-03-10T12:00:00Z",
    "paid_date": "2026-03-10T12:05:00Z",
    "commission": "45.00",
    "card_brand": "visa",
    "card_number": "4111****1111",
    "website_url": "https://myshop.com",
    "language": "ru",
    "items": [
      {
        "id": 1,
        "description": "Товар 1",
        "quantity": 2,
        "price": 750.00,
        "vat_code": 1,
        "payment_subject": 1,
        "payment_mode": 1
      }
    ],
    "receipts": [
      {
        "id": 1,
        "type": "sell",
        "status": "success",
        "created_at": "2026-03-10T12:05:30Z"
      }
    ]
  }
}
```

---

### PUT /payments/{id}

Оформляет возврат по успешному платежу.

**Параметры пути**:

| Параметр | Тип | Описание |
|----------|-----|----------|
| `id` | integer | ID платежа |

**Ответ** `200`:

```json
{
  "success": true,
  "message": "Запрос на возврат успешно отправлен"
}
```

> ⚠️ Возврат возможен только для платежей со статусом «Обработан» (3) при наличии достаточного баланса.

---

### GET /payments/{id}/receipt

Возвращает список фискальных чеков по платежу.

**Параметры пути**:

| Параметр | Тип | Описание |
|----------|-----|----------|
| `id` | integer | ID платежа |

**Ответ** `200`:

```json
{
  "success": true,
  "data": {
    "items": [
      {
        "id": 1,
        "type": "sell",
        "status": "success",
        "created_at": "2026-03-10T12:05:30Z"
      }
    ]
  }
}
```

---

## Выплаты (Payouts)

### GET /payouts

Возвращает список банковских выплат с фильтрами и пагинацией.

**Параметры запроса**:

| Параметр | Тип | Обязательный | Описание |
|----------|-----|:------------:|----------|
| `shop_id` | integer | ❌ | Фильтр по ID магазина |
| `status` | integer | ❌ | Фильтр по статусу (0–3) |
| `date_from` | string | ❌ | Начало периода |
| `date_to` | string | ❌ | Конец периода |
| `search` | string | ❌ | Поиск по сумме, получателю, счёту |
| `per_page` | integer | ❌ | Записей на страницу (1–100) |
| `pagination_type` | string | ❌ | `cursor` или `page` |
| `page` | integer | ❌ | Номер страницы |
| `cursor` | string | ❌ | Курсор пагинации |

**Статусы выплат**:

| Код | Описание |
|-----|----------|
| 0 | Создана |
| 1 | В обработке |
| 2 | Выплачена |
| 3 | Отменена |

**Ответ** `200`:

```json
{
  "success": true,
  "data": [
    {
      "id": 45,
      "shop_id": 1,
      "shop_title": "Мой магазин",
      "amount": "50000.00",
      "currency": "rub",
      "status": 2,
      "status_text": "Выплачена",
      "recipient": "ООО Ромашка",
      "payment_account": "40702810900000001234",
      "bank_name": "Сбербанк",
      "created_at": "2026-03-09T10:00:00Z"
    }
  ],
  "meta": {
    "per_page": 20,
    "next_cursor": null,
    "prev_cursor": null,
    "has_more": false
  }
}
```

---

### POST /payouts

Создаёт новую банковскую выплату.

**Тело запроса**:

| Поле | Тип | Обязательный | Описание |
|------|-----|:------------:|----------|
| `shop_id` | integer | ✅ | ID магазина |
| `amount` | number | ✅ | Сумма выплаты (≥ 1) |
| `currency` | string | ✅ | Валюта (`rub`) |
| `bic` | string | ✅ | БИК банка |
| `inn` | string | ✅ | ИНН получателя |
| `bank_name` | string | ✅ | Наименование банка |
| `recipient` | string | ✅ | Наименование получателя |
| `payment_account` | string | ✅ | Расчётный счёт |

**Пример запроса**:

```json
{
  "shop_id": 1,
  "amount": 50000.00,
  "currency": "rub",
  "bic": "044525225",
  "inn": "7707083893",
  "bank_name": "Сбербанк",
  "recipient": "ООО Ромашка",
  "payment_account": "40702810900000001234"
}
```

**Ответ** `201`:

```json
{
  "success": true,
  "data": {
    "id": 46
  }
}
```

---

### GET /payouts/{id}

Возвращает детальную информацию о выплате.

**Параметры пути**:

| Параметр | Тип | Описание |
|----------|-----|----------|
| `id` | integer | ID выплаты |

**Ответ** `200`:

```json
{
  "success": true,
  "data": {
    "id": 45,
    "shop_id": 1,
    "shop_title": "Мой магазин",
    "amount": "50000.00",
    "currency": "rub",
    "status": 2,
    "status_text": "Выплачена",
    "recipient": "ООО Ромашка",
    "payment_account": "40702810900000001234",
    "bank_name": "Сбербанк",
    "created_at": "2026-03-09T10:00:00Z",
    "bic": "044525225",
    "inn": "7707083893",
    "payment_purpose": "Перечисление денежных средств по договору...",
    "commission": "500.00",
    "paid_date": "2026-03-09T14:00:00Z"
  }
}
```

---

## Статистика (Statistics)

### GET /statistics

Возвращает сводную статистику за период, включая KPI, данные для графика и историю выводов.

**Параметры запроса**:

| Параметр | Тип | Обязательный | Описание |
|----------|-----|:------------:|----------|
| `shop_id` | integer | ✅ | ID магазина |
| `date_from` | string | ✅ | Начало периода |
| `date_to` | string | ✅ | Конец периода |
| `time_from` | string | ❌ | Время начала (HH:MM) |
| `time_to` | string | ❌ | Время конца (HH:MM) |
| `timezone` | string | ❌ | Таймзона (по умолчанию `Europe/Moscow`) |
| `group_by` | string | ❌ | Группировка: `day`, `week`, `month` |
| `withdrawals_page` | integer | ❌ | Страница истории выводов |
| `withdrawals_per_page` | integer | ❌ | Выводов на страницу |

**Ответ** `200`:

```json
{
  "success": true,
  "data": {
    "kpi": {
      "turnover": 150000.00,
      "income": 145000.00,
      "average_check": 1500.00,
      "payments_total": 100,
      "payments_created": 120,
      "refunds_total": 5000.00,
      "refunds_count": 3,
      "refunds_rate": 3.0,
      "conversion_rate": 83.3,
      "balance": 50000.00,
      "balance_available_simple": 48000.00,
      "available_for_withdrawal": 45000.00,
      "turnover_change": 10.5,
      "income_change": 8.2,
      "average_check_change": -2.1,
      "payments_total_change": 5.0,
      "refunds_total_change": 0.0
    },
    "daily_stats": [
      {
        "date": "12.03.2026",
        "created_count": 15,
        "processed_count": 12,
        "total_amount": 18000.00,
        "commission_amount": 540.00,
        "net_amount": 17460.00,
        "commission_rate": 3.0,
        "refunds_amount": 0.00,
        "error_amount": 0.00
      }
    ],
    "withdrawals": [],
    "withdrawals_pagination": {
      "current_page": 1,
      "last_page": 1,
      "per_page": 10,
      "total": 0
    },
    "period": {
      "from": "2026-03-01",
      "to": "2026-03-12",
      "timezone": "Europe/Moscow"
    },
    "shop": {
      "id": 1,
      "name": "Мой магазин"
    }
  }
}
```

---

### GET /statistics/breakdown

Возвращает разбивку платежей по статусам и методам оплаты за период.

**Параметры запроса**:

| Параметр | Тип | Обязательный | Описание |
|----------|-----|:------------:|----------|
| `shop_id` | integer | ✅ | ID магазина |
| `date_from` | string | ✅ | Начало периода |
| `date_to` | string | ✅ | Конец периода |
| `timezone` | string | ❌ | Таймзона |

**Ответ** `200`:

```json
{
  "success": true,
  "data": {
    "by_status": [
      { "label": "Обработан", "count": 95, "amount": 142500.00 },
      { "label": "Отменен", "count": 15, "amount": 22500.00 },
      { "label": "Ошибка", "count": 5, "amount": 7500.00 }
    ],
    "by_method": [
      { "label": "card", "count": 80, "amount": 120000.00 },
      { "label": "sbp", "count": 35, "amount": 52500.00 }
    ],
    "period": {
      "from": "2026-03-01",
      "to": "2026-03-12",
      "timezone": "Europe/Moscow"
    },
    "shop": {
      "id": 1,
      "name": "Мой магазин"
    }
  }
}
```

---

## Уведомления (Notifications)

### GET /notifications

Возвращает список уведомлений пользователя с пагинацией.

**Параметры запроса**:

| Параметр | Тип | Обязательный | Описание |
|----------|-----|:------------:|----------|
| `unread_only` | boolean | ❌ | Только непрочитанные |
| `per_page` | integer | ❌ | Записей на страницу (по умолчанию 20) |
| `pagination_type` | string | ❌ | `cursor` или `page` |
| `cursor` | string | ❌ | Курсор пагинации |
| `page` | integer | ❌ | Номер страницы |

**Ответ** `200`:

```json
{
  "success": true,
  "data": {
    "items": [
      {
        "id": "9a789c0b-1234-5678-90ab-cdef12345678",
        "user_text": "Успешная выплата на сумму 1000.00 RUB",
        "read_at": null,
        "created_at": "2026-03-12T10:00:00Z"
      }
    ],
    "meta": {
      "per_page": 20,
      "next_cursor": null,
      "prev_cursor": null,
      "has_more": false
    }
  }
}
```

---

### PUT /notifications/{id}/read

Помечает уведомление как прочитанное.

**Параметры пути**:

| Параметр | Тип | Описание |
|----------|-----|----------|
| `id` | string (UUID) | ID уведомления |

**Ответ** `200`:

```json
{
  "success": true,
  "message": "Операция успешно выполнена"
}
```

---

## Коды ошибок

### HTTP-коды

| Код | Описание |
|-----|----------|
| `200` | Успешный запрос |
| `201` | Ресурс успешно создан |
| `401` | Не авторизован (невалидный или отсутствующий токен) |
| `403` | Доступ запрещён (ресурс не принадлежит пользователю) |
| `404` | Ресурс не найден |
| `422` | Ошибка валидации |
| `429` | Слишком много запросов (rate limit) |
| `500` | Внутренняя ошибка сервера |

### Формат ошибки

```json
{
  "success": false,
  "message": "Описание ошибки"
}
```

### Формат ошибки валидации (422)

```json
{
  "success": false,
  "message": "Ошибка валидации",
  "errors": {
    "amount": ["Поле amount обязательно для заполнения"],
    "currency": ["Выбранное значение для currency недопустимо"]
  }
}
```

---

## См. также

- [Обзор](overview.md) — архитектура и общие принципы
- [Webhook](webhook.md) — обработка уведомлений
- [OpenAPI-спецификация](../openapi-v3.yaml) — машиночитаемая спецификация
