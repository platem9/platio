# PHP SDK — Platio

PHP SDK для работы с [Platio API v3](https://platio.by/api/v3).

## Требования

- **PHP** 8.1+
- **GuzzleHTTP** 7.0+

## Установка

```bash
composer require platio/sdk
```

## Конфигурация

```php
<?php

use Platio\Sdk\PlatioClient;

// Базовая инициализация
$client = new PlatioClient('your-api-token');

// С кастомными параметрами
$client = new PlatioClient('your-api-token', [
    'base_url' => 'https://platio.by/api/v3', // по умолчанию
    'timeout'  => 60,                          // по умолчанию 30 секунд
]);
```

| Параметр | Тип | По умолчанию | Описание |
|----------|-----|-------------|----------|
| `token` | string | — | Bearer-токен из ЛК Platio (обязательный) |
| `base_url` | string | `https://platio.by/api/v3` | Базовый URL API |
| `timeout` | integer | `30` | Таймаут HTTP-запроса в секундах |

---

## Магазины (Shops)

### Список магазинов

```php
$shops = $client->shops()->list();

foreach ($shops as $shop) {
    echo "#{$shop->id}: {$shop->title} — {$shop->status_text}\n";
}
```

### Настройки уведомлений о платежах

```php
$client->shops()->updatePaymentSettings($shopId, [
    'callback_payment_url' => 'https://your-domain.com/webhook/payment',
    'callback_events' => [
        'payment_canceled'  => true,
        'payment_succeeded' => true,
        'refund_canceled'   => true,
        'refund_succeeded'  => true,
    ],
]);
```

### Настройки уведомлений о выплатах

```php
$client->shops()->updatePayoutSettings($shopId, [
    'callback_payout_url' => 'https://your-domain.com/webhook/payout',
    'callback_events' => [
        'payout_canceled'  => true,
        'payout_succeeded' => true,
        'payout_pending'   => true,
        'payout_failed'    => true,
    ],
]);
```

---

## Балансы (Balances)

```php
$balances = $client->balances()->getByShop($shopId);

foreach ($balances as $balance) {
    echo "{$balance->currency}: баланс {$balance->balance}, доступно {$balance->available}, холд {$balance->hold}\n";
}
```

---

## Платежи (Payments)

### Список платежей

```php
// Без фильтров
$payments = $client->payments()->list();

// С фильтрами и пагинацией
$result = $client->payments()->list([
    'shop_id'         => 1,
    'status'          => 3,            // Обработан
    'date_from'       => '2026-01-01',
    'date_to'         => '2026-01-31',
    'payment_method'  => 'card',
    'per_page'        => 50,
    'pagination_type' => 'page',
    'page'            => 1,
]);

$payments   = $result['data'];
$pagination = $result['meta'];
```

### Создание платежа

```php
$response = $client->payments()->create([
    'shop_id'     => 1,
    'amount'      => 1500.00,
    'currency'    => 'rub',
    'description' => 'Оплата заказа №123',
    'client'      => 'client@example.com',
    'external_id' => 'order-123',
    'website_url' => 'https://myshop.com',
    'language'    => 'ru',
    'items'       => [
        [
            'description'     => 'Товар 1',
            'quantity'        => 2,
            'price'           => 750.00,
            'vat_code'        => 1,
            'payment_subject' => 1,
            'payment_mode'    => 1,
        ],
    ],
]);

$paymentId  = $response['data']['id'];
$paymentUrl = $response['data']['payment_url'];

// Перенаправление клиента на страницу оплаты
header("Location: {$paymentUrl}");
```

### Информация о платеже

```php
$payment = $client->payments()->get($paymentId);

echo "Статус: {$payment->status_text}\n";
echo "Сумма: {$payment->amount} {$payment->currency}\n";
echo "Комиссия: {$payment->commission}\n";
echo "Карта: {$payment->card_brand} {$payment->card_number}\n";
```

### Возврат платежа

```php
$response = $client->payments()->refund($paymentId);
```

### Чеки по платежу

```php
$receipts = $client->payments()->getReceipts($paymentId);

foreach ($receipts as $receipt) {
    echo "Чек #{$receipt->id}: {$receipt->type} — {$receipt->status}\n";
}
```

---

## Выплаты (Payouts)

### Список выплат

```php
$result = $client->payouts()->list([
    'shop_id'   => 1,
    'status'    => 2, // Выплачена
    'date_from' => '2026-01-01',
    'date_to'   => '2026-01-31',
]);

$payouts = $result['data'];
```

### Создание выплаты

```php
$response = $client->payouts()->create([
    'shop_id'         => 1,
    'amount'          => 50000.00,
    'currency'        => 'rub',
    'bic'             => '044525225',
    'inn'             => '7707083893',
    'bank_name'       => 'Сбербанк',
    'recipient'       => 'ООО Ромашка',
    'payment_account' => '40702810900000001234',
]);

$payoutId = $response['data']['id'];
```

### Информация о выплате

```php
$payout = $client->payouts()->get($payoutId);

echo "Статус: {$payout->status_text}\n";
echo "Получатель: {$payout->recipient}\n";
echo "Счёт: {$payout->payment_account}\n";
```

---

## Статистика (Statistics)

### Общая статистика

```php
$statistics = $client->statistics()->get([
    'shop_id'   => 1,
    'date_from' => '2026-01-01',
    'date_to'   => '2026-01-31',
    'timezone'  => 'Europe/Moscow',
    'group_by'  => 'day',
]);

$kpi = $statistics->kpi;
echo "Оборот: {$kpi->turnover}\n";
echo "Доход: {$kpi->income}\n";
echo "Средний чек: {$kpi->average_check}\n";
echo "Конверсия: {$kpi->conversion_rate}%\n";

foreach ($statistics->daily_stats as $day) {
    echo "{$day->date}: {$day->processed_count} платежей на сумму {$day->total_amount}\n";
}
```

### Разбивка статистики

```php
$breakdown = $client->statistics()->breakdown([
    'shop_id'   => 1,
    'date_from' => '2026-01-01',
    'date_to'   => '2026-01-31',
]);

echo "По статусам:\n";
foreach ($breakdown->by_status as $item) {
    echo "  {$item->label}: {$item->count} платежей, {$item->amount} руб.\n";
}

echo "По методам оплаты:\n";
foreach ($breakdown->by_method as $item) {
    echo "  {$item->label}: {$item->count} платежей, {$item->amount} руб.\n";
}
```

---

## Уведомления (Notifications)

### Список уведомлений

```php
$result = $client->notifications()->list([
    'unread_only' => true,
    'per_page'    => 20,
]);

$notifications = $result['items'];
$pagination    = $result['meta'];

foreach ($notifications as $notification) {
    echo "[{$notification->created_at}] {$notification->user_text}\n";
}
```

### Отметка как прочитанного

```php
$client->notifications()->markAsRead($notificationId);
```

---

## Webhook обработка

Для обработки webhook-уведомлений от Platio используйте `WebhookHandler`:

```php
<?php

use Platio\Sdk\Webhook\WebhookHandler;

$webhookHandler = new WebhookHandler();

try {
    // Парсинг из php://input
    $payload = $webhookHandler->parseFromGlobals();

    // Или из строки JSON
    $payload = $webhookHandler->parse($jsonString);

    // Проверка статуса
    if ($payload->isSuccess()) {
        // Платёж успешно оплачен
        echo "Платёж {$payload->id} успешен\n";
    } elseif ($payload->isCanceled()) {
        // Платёж отменён
        echo "Платёж {$payload->id} отменён\n";
    }

    // Доступ к данным
    echo "ID: {$payload->id}\n";
    echo "Сумма: {$payload->amount}\n";
    echo "Валюта: {$payload->currency}\n";
    echo "UUID: {$payload->uuid}\n";
    echo "Статус: {$payload->paymentStatus}\n";

    http_response_code(200);
} catch (\Exception $e) {
    http_response_code(400);
    echo "Ошибка: " . $e->getMessage();
}
```

> Подробнее о webhook см. [Webhook документацию](webhook.md).

---

## Обработка ошибок

SDK выбрасывает типизированные исключения:

| Исключение | HTTP-код | Описание |
|------------|----------|----------|
| `AuthenticationException` | 401 | Невалидный или отсутствующий токен |
| `ValidationException` | 422 | Ошибка валидации входных данных |
| `ApiException` | 4xx/5xx | Прочие ошибки API |

### Пример обработки

```php
use Platio\Sdk\Exception\AuthenticationException;
use Platio\Sdk\Exception\ValidationException;
use Platio\Sdk\Exception\ApiException;

try {
    $response = $client->payments()->create($data);
} catch (AuthenticationException $e) {
    // 401 — неверный токен
    echo "Ошибка аутентификации: " . $e->getMessage();
} catch (ValidationException $e) {
    // 422 — ошибка валидации
    echo "Ошибка валидации: " . $e->getMessage();
    // Получение списка ошибок по полям
    print_r($e->getErrors());
    // ['amount' => ['Поле amount обязательно'], ...]
} catch (ApiException $e) {
    // Прочие HTTP-ошибки
    echo "Ошибка API [{$e->getCode()}]: " . $e->getMessage();
}
```

### Иерархия исключений

```
PlatioException (интерфейс)
├── ApiException (код, сообщение)
│   ├── AuthenticationException (401)
│   └── ValidationException (422, errors)
```

---

## См. также

- [Обзор](overview.md) — архитектура и общие принципы
- [API Reference](api-reference.md) — полный справочник эндпоинтов
- [Webhook](webhook.md) — обработка уведомлений
- [Исходный код PHP SDK](../php/)
