# Webhook — обработка уведомлений Platio

## Описание

Platio отправляет POST-запросы с JSON-телом на ваш callback URL при изменении статуса платежа. Webhook-уведомления позволяют автоматически обновлять статус заказа в вашей системе без необходимости периодического опроса API.

### Как это работает

1. Вы указываете **Callback URL** в настройках магазина в [личном кабинете Platio](https://platio.by) или через API (`PUT /shops/{id}/payment-settings`)
2. Клиент совершает оплату (или отменяет её)
3. Platio отправляет **POST-запрос** с JSON-телом на ваш Callback URL
4. Ваш сервер обрабатывает уведомление и возвращает HTTP `200`

> ⚠️ Webhook отправляется без криптографической подписи. Рекомендации по безопасности — в разделе [Безопасность](#рекомендации-по-безопасности).

## Формат payload

Platio отправляет `POST` запрос с заголовком `Content-Type: application/json` и следующим телом:

```json
{
  "id": 123,
  "amount": "1500.00",
  "currency": "rub",
  "uuid": "order-123",
  "payment_status": "success"
}
```

### Описание полей

| Поле | Тип | Описание |
|------|-----|----------|
| `id` | integer | ID платежа в системе Platio |
| `amount` | string | Сумма платежа (с точностью до копеек) |
| `currency` | string | Валюта платежа (`rub`) |
| `uuid` | string | Внешний идентификатор (`external_id`), переданный при создании платежа |
| `payment_status` | string | Статус платежа: `success` или `cancel` |

### Значения payment_status

| Значение | Описание |
|----------|----------|
| `success` | Платёж успешно оплачен |
| `cancel` | Платёж отменён |

## Настройка Callback URL в ЛК Platio

### Через личный кабинет

1. Войдите в [личный кабинет Platio](https://platio.by)
2. Перейдите в настройки магазина
3. Укажите **Callback URL** — URL-адрес, на который будут приходить уведомления
4. Выберите события, о которых хотите получать уведомления
5. Сохраните изменения

### Через API

```bash
curl -X PUT https://platio.by/api/v3/shops/1/payment-settings \
  -H "Authorization: Bearer your-api-token" \
  -H "Content-Type: application/json" \
  -d '{
    "callback_payment_url": "https://yoursite.com/webhook/payment",
    "callback_events": {
      "payment_succeeded": true,
      "payment_canceled": true,
      "refund_succeeded": true,
      "refund_canceled": true
    }
  }'
```

### Callback URL для CMS-модулей

| CMS | Webhook URL |
|-----|------------|
| WordPress / WooCommerce | `https://yoursite.com/?wc-api=platio_payment` |
| 1С-Битрикс | `https://yoursite.com/bitrix/tools/platio_callback.php` |
| Joomla | `https://yoursite.com/index.php?option=com_platio&task=callback` |

---

## Примеры обработки Webhook

### PHP

```php
<?php

use Platio\Sdk\Webhook\WebhookHandler;

$webhookHandler = new WebhookHandler();

try {
    // Обработка из глобального входа (php://input)
    $payload = $webhookHandler->parseFromGlobals();

    if ($payload->isSuccess()) {
        // Платёж успешно оплачен
        // Обновляем статус заказа по $payload->uuid
        updateOrderStatus($payload->uuid, 'paid');
    } elseif ($payload->isCanceled()) {
        // Платёж отменён
        updateOrderStatus($payload->uuid, 'canceled');
    }

    http_response_code(200);
    echo json_encode(['status' => 'ok']);
} catch (\Exception $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
}
```

### Go

```go
package main

import (
    "fmt"
    "log"
    "net/http"

    "github.com/platio/sdk-go/platio"
)

func webhookHandler(w http.ResponseWriter, r *http.Request) {
    payload, err := platio.ParseWebhookRequest(r)
    if err != nil {
        http.Error(w, "Invalid webhook", http.StatusBadRequest)
        return
    }

    if payload.IsSuccess() {
        // Платёж успешно оплачен
        fmt.Printf("Платёж %d на сумму %s %s успешен (UUID: %s)\n",
            payload.ID, payload.Amount, payload.Currency, payload.UUID)
        // updateOrderStatus(payload.UUID, "paid")
    }

    if payload.IsCanceled() {
        // Платёж отменён
        fmt.Printf("Платёж %d отменён (UUID: %s)\n", payload.ID, payload.UUID)
        // updateOrderStatus(payload.UUID, "canceled")
    }

    w.WriteHeader(http.StatusOK)
}

func main() {
    http.HandleFunc("/webhook/payment", webhookHandler)
    log.Fatal(http.ListenAndServe(":8080", nil))
}
```

### Python (Flask)

```python
from flask import Flask, request
from platio import WebhookHandler

app = Flask(__name__)
handler = WebhookHandler()

@app.post("/webhook/payment")
def payment_webhook():
    payload = handler.parse_from_request(request)

    if payload.is_success:
        # Платёж успешно оплачен
        print(f"Платёж #{payload.id} на {payload.amount} {payload.currency} успешен")
        # update_order_status(payload.uuid, "paid")
    elif payload.is_canceled:
        # Платёж отменён
        print(f"Платёж #{payload.id} отменён")
        # update_order_status(payload.uuid, "canceled")

    return {"status": "ok"}
```

### Python (Django)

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

### Node.js (Express)

```typescript
import express from 'express';
import { WebhookHandler } from '@platio/sdk';

const app = express();
const webhook = new WebhookHandler();

app.post('/webhook/payment', express.json(), (req, res) => {
  try {
    const payload = webhook.parseFromRequest(req);

    if (webhook.isSuccess(payload)) {
      // Платёж успешно оплачен
      console.log(`Платёж ${payload.uuid} на ${payload.amount} ${payload.currency} успешен`);
      // await updateOrderStatus(payload.uuid, 'paid');
    } else if (webhook.isCanceled(payload)) {
      // Платёж отменён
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

---

## Рекомендации по безопасности

Поскольку webhook-уведомления от Platio не содержат криптографической подписи, рекомендуется принимать дополнительные меры для защиты endpoint:

### 1. Проверка через API

После получения webhook верифицируйте статус платежа через API:

```php
// PHP — проверка статуса платежа через API
$payload = $webhookHandler->parseFromGlobals();
$payment = $client->payments()->get($payload->id);

if ($payment->status === 3 && $payment->external_id === $payload->uuid) {
    // Статус подтверждён через API — можно обновлять заказ
}
```

### 2. Секретный URL

Используйте сложный непредсказуемый путь для webhook URL:

```
❌ https://yoursite.com/webhook
✅ https://yoursite.com/webhook/platio/a1b2c3d4e5f6g7h8
```

### 3. Ограничение по IP

Если возможно, ограничьте доступ к webhook URL по IP-адресам Platio.

### 4. Проверка HTTP-метода

Обрабатывайте только POST-запросы:

```php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}
```

### 5. Идемпотентность

Убедитесь, что повторная обработка одного и того же webhook не приводит к дублированию операций. Проверяйте, не был ли заказ уже обработан:

```php
$order = getOrderByExternalId($payload->uuid);
if ($order->status === 'paid') {
    // Уже обработан — пропускаем
    http_response_code(200);
    exit;
}
```

### 6. Callback Secret (Joomla)

Модуль Joomla поддерживает опциональный Callback Secret — секретный ключ, передаваемый в заголовке `X-Platio-Secret`. Настройте его в параметрах плагина.

---

## Отладка

Для диагностики проблем с webhook:

1. Убедитесь, что ваш URL доступен извне через HTTPS
2. Проверьте, что сервер отвечает HTTP `200` на POST-запрос
3. Включите логирование входящих запросов
4. Используйте сервисы вроде [webhook.site](https://webhook.site) для тестирования

---

## См. также

- [API Reference](api-reference.md) — эндпоинт настройки Callback URL
- [PHP SDK](php-sdk.md#webhook-обработка) — обработка webhook в PHP
- [Go SDK](golang-sdk.md#обработка-webhook) — обработка webhook в Go
- [Python SDK](python-sdk.md#обработка-webhook) — обработка webhook в Python
- [Node.js SDK](nodejs-sdk.md#обработка-webhook) — обработка webhook в Node.js
