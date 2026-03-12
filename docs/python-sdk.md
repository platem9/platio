# Python SDK — Platio

Python SDK для работы с [Platio API v3](https://platio.by/api/v3).

## Требования

- **Python** 3.10+
- **requests** ≥ 2.28
- **pydantic** ≥ 2.0

## Установка

```bash
pip install platio-sdk
```

Или из исходников:

```bash
pip install -e .
```

## Конфигурация

```python
from platio import PlatioClient

# Базовая инициализация
client = PlatioClient(token="your-api-token")

# С кастомными параметрами
client = PlatioClient(
    token="your-api-token",
    base_url="https://platio.by/api/v3",  # по умолчанию
    timeout=60,                            # по умолчанию 30 секунд
)
```

| Параметр | Тип | По умолчанию | Описание |
|----------|-----|-------------|----------|
| `token` | str | — | Bearer-токен из ЛК Platio (обязательный) |
| `base_url` | str | `https://platio.by/api/v3` | Базовый URL API |
| `timeout` | int | `30` | Таймаут HTTP-запроса в секундах |

---

## Магазины (Shops)

### Список магазинов

```python
shops = client.shops.list()

for shop in shops:
    print(f"#{shop.id}: {shop.title} ({shop.status_text})")
```

### Настройки уведомлений о платежах

```python
client.shops.update_payment_settings(shop_id=1, data={
    "callback_payment_url": "https://example.com/callback/payment",
    "callback_events": {
        "payment_canceled": True,
        "payment_succeeded": True,
        "refund_canceled": True,
        "refund_succeeded": True,
    },
})
```

### Настройки уведомлений о выплатах

```python
client.shops.update_payout_settings(shop_id=1, data={
    "callback_payout_url": "https://example.com/callback/payout",
    "callback_events": {
        "payout_canceled": True,
        "payout_succeeded": True,
        "payout_pending": True,
        "payout_failed": True,
    },
})
```

---

## Балансы (Balances)

```python
balances = client.balances.get_by_shop(shop_id=1)

for b in balances:
    print(f"{b.currency}: баланс {b.balance}, доступно {b.available}, холд {b.hold}")
```

---

## Платежи (Payments)

### Список платежей

```python
# С фильтрами и пагинацией
result = client.payments.list(
    shop_id=1,
    status=3,
    date_from="2026-01-01",
    date_to="2026-01-31",
    payment_method="card",
    per_page=50,
    pagination_type="page",
    page=1,
)

payments = result["data"]
meta = result["meta"]

for p in payments:
    print(f"Платёж #{p.id}: {p.amount} {p.currency} — {p.status_text}")
```

### Создание платежа

```python
# Через словарь
response = client.payments.create({
    "shop_id": 1,
    "amount": 1500.00,
    "currency": "rub",
    "description": "Оплата заказа №123",
    "client": "client@email.com",
    "external_id": "order-123",
})

payment_url = response["data"]["payment_url"]
print(f"Ссылка на оплату: {payment_url}")

# Через модель
from platio.models import CreatePaymentRequest

req = CreatePaymentRequest(
    shop_id=1,
    amount=1500.00,
    currency="rub",
    description="Оплата заказа №123",
    client="client@email.com",
    external_id="order-123",
)
response = client.payments.create(req)
```

### Информация о платеже

```python
detail = client.payments.get(payment_id=123)

print(f"Статус: {detail.status_text}")
print(f"Сумма: {detail.amount} {detail.currency}")
print(f"Комиссия: {detail.commission}")
```

### Возврат платежа

```python
client.payments.refund(payment_id=123)
```

### Чеки по платежу

```python
receipts = client.payments.get_receipts(payment_id=123)

for r in receipts:
    print(f"Чек #{r.id}: {r.type} — {r.status}")
```

---

## Выплаты (Payouts)

### Список выплат

```python
result = client.payouts.list(shop_id=1, status=2)

for p in result["data"]:
    print(f"Выплата #{p.id}: {p.amount} {p.currency} — {p.status_text}")
```

### Создание выплаты

```python
response = client.payouts.create({
    "shop_id": 1,
    "amount": 50000.00,
    "currency": "rub",
    "bic": "044525225",
    "inn": "7707083893",
    "bank_name": "Сбербанк",
    "recipient": "ООО Ромашка",
    "payment_account": "40702810900000001234",
})

payout_id = response["data"]["id"]
```

### Информация о выплате

```python
detail = client.payouts.get(payout_id=45)
print(f"Статус: {detail.status_text}, Получатель: {detail.recipient}")
```

---

## Статистика (Statistics)

### Общая статистика

```python
stats = client.statistics.get(
    shop_id=1,
    date_from="2026-01-01",
    date_to="2026-01-31",
    timezone="Europe/Moscow",
    group_by="day",
)

print(f"Оборот: {stats.kpi.turnover}")
print(f"Доход: {stats.kpi.income}")
print(f"Средний чек: {stats.kpi.average_check}")
print(f"Конверсия: {stats.kpi.conversion_rate}%")

for day in stats.daily_stats:
    print(f"{day.date}: {day.processed_count} платежей на сумму {day.total_amount}")
```

### Разбивка статистики

```python
breakdown = client.statistics.breakdown(
    shop_id=1,
    date_from="2026-01-01",
    date_to="2026-01-31",
)

print("По статусам:")
for item in breakdown.by_status:
    print(f"  {item.label}: {item.count} платежей, {item.amount} руб.")

print("По методам:")
for item in breakdown.by_method:
    print(f"  {item.label}: {item.count} платежей, {item.amount} руб.")
```

---

## Уведомления (Notifications)

### Список уведомлений

```python
result = client.notifications.list(unread_only=True, per_page=10)

for n in result["data"]["items"]:
    print(f"[{n.created_at}] {n.user_text}")
```

### Отметка как прочитанного

```python
client.notifications.mark_as_read(
    notification_id="9a789c0b-1234-5678-90ab-cdef12345678"
)
```

---

## Обработка Webhook

### Базовый парсинг

```python
from platio import WebhookHandler

handler = WebhookHandler()

payload = handler.parse(
    '{"id":123,"amount":"1500.00","currency":"rub","uuid":"order-123","payment_status":"success"}'
)

if payload.is_success:
    print(f"Платёж #{payload.id} успешен: {payload.amount} {payload.currency}")
elif payload.is_canceled:
    print(f"Платёж #{payload.id} отменён")
```

### Интеграция с Flask

```python
from flask import Flask, request
from platio import WebhookHandler

app = Flask(__name__)
handler = WebhookHandler()

@app.post("/webhook/payment")
def payment_webhook():
    payload = handler.parse_from_request(request)

    if payload.is_success:
        # Обновление статуса заказа
        print(f"Платёж #{payload.id} на {payload.amount} {payload.currency} успешен")
        # update_order_status(payload.uuid, "paid")
    elif payload.is_canceled:
        print(f"Платёж #{payload.id} отменён")
        # update_order_status(payload.uuid, "canceled")

    return {"status": "ok"}
```

### Интеграция с Django

```python
import json
from django.http import JsonResponse
from django.views.decorators.csrf import csrf_exempt
from platio import WebhookHandler

handler = WebhookHandler()

@csrf_exempt
def payment_webhook(request):
    payload = handler.parse_from_request(request)

    if payload.is_success:
        # Обработка успешного платежа
        # update_order_status(payload.uuid, "paid")
        pass
    elif payload.is_canceled:
        # Обработка отмены
        # update_order_status(payload.uuid, "canceled")
        pass

    return JsonResponse({"status": "ok"})
```

> Подробнее о webhook см. [Webhook документацию](webhook.md).

---

## Обработка ошибок

```python
from platio.exceptions import (
    ApiError,
    AuthenticationError,
    NotFoundError,
    ValidationError,
)

try:
    detail = client.payments.get(payment_id=99999)
except AuthenticationError:
    print("Неверный токен")
except NotFoundError:
    print("Платёж не найден")
except ValidationError as e:
    print(f"Ошибка валидации: {e.errors}")
    # e.errors: {'field': ['сообщение об ошибке'], ...}
except ApiError as e:
    print(f"Ошибка API [{e.status_code}]: {e.message}")
```

**Иерархия исключений**:

```
ApiError (status_code, message)
├── AuthenticationError (401)
├── NotFoundError (404)
└── ValidationError (422, errors)
```

---

## Тестирование

```bash
pip install -e ".[dev]"
pytest
```

---

## См. также

- [Обзор](overview.md) — архитектура и общие принципы
- [API Reference](api-reference.md) — полный справочник эндпоинтов
- [Webhook](webhook.md) — обработка уведомлений
- [Исходный код Python SDK](../python/)
