# Platio SDK для Python

Python SDK для работы с [Platio API v3](https://platio.by).

## Требования

- Python 3.10+
- requests >= 2.28
- pydantic >= 2.0

## Установка

```bash
pip install platio-sdk
```

Или из исходников:

```bash
pip install -e .
```

## Quick Start

```python
from platio import PlatioClient

client = PlatioClient(token="your-bearer-token")

# Список магазинов
shops = client.shops.list()
for shop in shops:
    print(f"{shop.id}: {shop.title} ({shop.status_text})")
```

## Использование

### Инициализация клиента

```python
from platio import PlatioClient

# С настройками по умолчанию
client = PlatioClient(token="your-token")

# С кастомными настройками
client = PlatioClient(
    token="your-token",
    base_url="https://platio.by/api/v3",
    timeout=60,
)
```

### Магазины

```python
# Список магазинов
shops = client.shops.list()

# Обновить настройки уведомлений платежей
client.shops.update_payment_settings(shop_id=1, data={
    "callback_payment_url": "https://example.com/callback/payment",
    "callback_events": {
        "payment_canceled": True,
        "payment_succeeded": True,
        "refund_canceled": True,
        "refund_succeeded": True,
    },
})

# Обновить настройки уведомлений выплат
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

### Балансы

```python
balances = client.balances.get_by_shop(shop_id=1)
for b in balances:
    print(f"{b.currency}: {b.available} (холд: {b.hold})")
```

### Платежи

```python
# Список платежей с фильтрами
result = client.payments.list(
    shop_id=1,
    status=3,
    date_from="2026-03-01",
    date_to="2026-03-12",
    per_page=50,
    pagination_type="page",
    page=1,
)
payments = result["data"]
meta = result["meta"]

# Создание платежа
response = client.payments.create({
    "shop_id": 1,
    "amount": 1500.00,
    "currency": "rub",
    "description": "Оплата заказа №123",
    "client": "client@email.com",
    "external_id": "order-123",
})
payment_url = response["data"]["payment_url"]

# Создание платежа через модель
from platio.models import CreatePaymentRequest

req = CreatePaymentRequest(
    shop_id=1,
    amount=1500.00,
    currency="rub",
    description="Оплата заказа №123",
)
response = client.payments.create(req)

# Детали платежа
detail = client.payments.get(payment_id=123)
print(f"Статус: {detail.status_text}, Комиссия: {detail.commission}")

# Возврат
client.payments.refund(payment_id=123)

# Чеки по платежу
receipts = client.payments.get_receipts(payment_id=123)
```

### Выплаты

```python
# Список выплат
result = client.payouts.list(shop_id=1, status=2)

# Создание выплаты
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

# Детали выплаты
detail = client.payouts.get(payout_id=45)
```

### Статистика

```python
# Общая статистика (KPI, график, выводы)
stats = client.statistics.get(
    shop_id=1,
    date_from="2026-03-01",
    date_to="2026-03-12",
    timezone="Europe/Moscow",
    group_by="day",
)
print(f"Оборот: {stats.kpi.turnover}")
print(f"Конверсия: {stats.kpi.conversion_rate}%")

# Разбивка по статусам и методам
breakdown = client.statistics.breakdown(
    shop_id=1,
    date_from="2026-03-01",
    date_to="2026-03-12",
)
for item in breakdown.by_status:
    print(f"{item.label}: {item.count} ({item.amount})")
```

### Уведомления

```python
# Список уведомлений
result = client.notifications.list(unread_only=True, per_page=10)

# Пометить как прочитанное
client.notifications.mark_as_read(notification_id="9a789c0b-1234-5678-90ab-cdef12345678")
```

## Обработка Webhook

### Базовый парсинг

```python
from platio import WebhookHandler

handler = WebhookHandler()
payload = handler.parse('{"id":123,"amount":"1500.00","currency":"rub","uuid":"order-123","payment_status":"success"}')

if payload.is_success:
    print("Платёж успешен!")
elif payload.is_canceled:
    print("Платёж отменён")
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
        # Обработка успешного платежа
        print(f"Платёж #{payload.id} на {payload.amount} {payload.currency} успешен")
    elif payload.is_canceled:
        # Обработка отмены
        print(f"Платёж #{payload.id} отменён")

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
        pass
    elif payload.is_canceled:
        # Обработка отмены
        pass

    return JsonResponse({"status": "ok"})
```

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
except ApiError as e:
    print(f"Ошибка API [{e.status_code}]: {e.message}")
```

## Тестирование

```bash
pip install -e ".[dev]"
pytest
```

## Лицензия

MIT
