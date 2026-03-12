# Platio PHP SDK

PHP SDK для работы с Platio API v3.

## Установка

Установите пакет через Composer:

```bash
composer require platio/sdk
```

## Быстрый старт

```php
<?php

require_once 'vendor/autoload.php';

use Platio\Sdk\PlatioClient;

// Создайте экземпляр клиента с вашим токеном
$client = new PlatioClient('your-api-token');

// Получите список магазинов
$shops = $client->shops()->list();

foreach ($shops as $shop) {
    echo "Магазин: {$shop->title}\n";
    
    // Получите балансы для магазина
    $balances = $client->balances()->getByShop($shop->id);
    
    foreach ($balances as $balance) {
        echo "Баланс ({$balance->currency}): {$balance->balance}\n";
    }
}
```

## Использование

### Магазины

Получение списка магазинов:

```php
$shops = $client->shops()->list();
```

Обновление настроек уведомлений платежей:

```php
$data = [
    'callback_payment_url' => 'https://your-domain.com/webhook/payment',
    'callback_events' => [
        'payment_canceled' => true,
        'payment_succeeded' => true,
        'refund_canceled' => true,
        'refund_succeeded' => true
    ]
];

$response = $client->shops()->updatePaymentSettings($shopId, $data);
```

Обновление настроек уведомлений выплат:

```php
$data = [
    'callback_payout_url' => 'https://your-domain.com/webhook/payout',
    'callback_events' => [
        'payout_canceled' => true,
        'payout_succeeded' => true,
        'payout_pending' => true,
        'payout_failed' => true
    ]
];

$response = $client->shops()->updatePayoutSettings($shopId, $data);
```

### Платежи

Получение списка платежей:

```php
// Без фильтров
$payments = $client->payments()->list();

// С фильтрами
$filters = [
    'shop_id' => 1,
    'status' => 3, // Обработан
    'date_from' => '2026-01-01',
    'date_to' => '2026-01-31',
    'per_page' => 50
];

$result = $client->payments()->list($filters);
$payments = $result['data'];
$pagination = $result['meta'];
```

Создание платежа:

```php
$data = [
    'shop_id' => 1,
    'amount' => 1500.00,
    'currency' => 'rub',
    'description' => 'Оплата заказа №123',
    'client' => 'client@example.com',
    'external_id' => 'order-123',
    'website_url' => 'https://myshop.com'
];

$response = $client->payments()->create($data);
$paymentUrl = $response['data']['payment_url'];
```

Получение информации о платеже:

```php
$payment = $client->payments()->get($paymentId);
echo "Статус: {$payment->status_text}";
```

Оформление возврата:

```php
$response = $client->payments()->refund($paymentId);
```

Получение чеков по платежу:

```php
$receipts = $client->payments()->getReceipts($paymentId);
```

### Выплаты

Получение списка выплат:

```php
$filters = [
    'shop_id' => 1,
    'status' => 2, // Выплачена
    'date_from' => '2026-01-01',
    'date_to' => '2026-01-31'
];

$result = $client->payouts()->list($filters);
$payouts = $result['data'];
```

Создание выплаты:

```php
$data = [
    'shop_id' => 1,
    'amount' => 50000.00,
    'currency' => 'rub',
    'bic' => '044525225',
    'inn' => '7707083893',
    'bank_name' => 'Сбербанк',
    'recipient' => 'ООО Ромашка',
    'payment_account' => '40702810900000001234'
];

$response = $client->payouts()->create($data);
$payoutId = $response['data']['id'];
```

Получение информации о выплате:

```php
$payout = $client->payouts()->get($payoutId);
echo "Статус: {$payout->status_text}";
```

### Статистика

Получение общей статистики:

```php
$params = [
    'shop_id' => 1,
    'date_from' => '2026-01-01',
    'date_to' => '2026-01-31',
    'timezone' => 'Europe/Moscow'
];

$statistics = $client->statistics()->get($params);
$kpi = $statistics->kpi;
$dailyStats = $statistics->daily_stats;
```

Получение разбивки статистики:

```php
$params = [
    'shop_id' => 1,
    'date_from' => '2026-01-01',
    'date_to' => '2026-01-31'
];

$breakdown = $client->statistics()->breakdown($params);
$byStatus = $breakdown->by_status;
$byMethod = $breakdown->by_method;
```

### Уведомления

Получение списка уведомлений:

```php
$filters = [
    'unread_only' => true,
    'per_page' => 20
];

$result = $client->notifications()->list($filters);
$notifications = $result['items'];
$pagination = $result['meta'];
```

Отметка уведомления как прочитанного:

```php
$client->notifications()->markAsRead($notificationId);
```

## Webhook обработка

Для обработки webhook-уведомлений от Platio используйте `WebhookHandler`:

```php
<?php

use Platio\Sdk\Webhook\WebhookHandler;

$webhookHandler = new WebhookHandler();

try {
    // Обработка из глобального входа
    $payload = $webhookHandler->parseFromGlobals();
    
    // Или обработка из строки JSON
    $json = '{"id": 123, "amount": "1500.00", "currency": "rub", "uuid": "order-123", "payment_status": "success"}';
    $payload = $webhookHandler->parse($json);
    
    // Проверка статуса платежа
    if ($payload->isSuccess()) {
        echo "Платеж успешно завершен";
    } elseif ($payload->isCanceled()) {
        echo "Платеж отменен";
    }
    
    // Доступ к данным
    echo "ID: {$payload->id}";
    echo "Сумма: {$payload->amount}";
    echo "Валюта: {$payload->currency}";
    echo "UUID: {$payload->uuid}";
} catch (\Exception $e) {
    // Обработка ошибок
    http_response_code(400);
    echo "Ошибка обработки webhook: " . $e->getMessage();
}
```

## Обработка ошибок

SDK выбрасывает следующие исключения:

- `Platio\Sdk\Exception\AuthenticationException` - ошибка аутентификации (401)
- `Platio\Sdk\Exception\ValidationException` - ошибка валидации (422), можно получить ошибки через `$exception->getErrors()`
- `Platio\Sdk\Exception\ApiException` - другие ошибки API (4xx, 5xx)

Пример обработки ошибок:

```php
use Platio\Sdk\Exception\AuthenticationException;
use Platio\Sdk\Exception\ValidationException;
use Platio\Sdk\Exception\ApiException;

try {
    $shops = $client->shops()->list();
} catch (AuthenticationException $e) {
    echo "Ошибка аутентификации: " . $e->getMessage();
} catch (ValidationException $e) {
    echo "Ошибка валидации: " . $e->getMessage();
    print_r($e->getErrors());
} catch (ApiException $e) {
    echo "Ошибка API: " . $e->getMessage();
    echo "Код: " . $e->getCode();
}
```

## Конфигурация

Вы можете настроить параметры клиента:

```php
$client = new PlatioClient('your-api-token', [
    'base_url' => 'https://custom-domain.com/api/v3', // по умолчанию 'https://platio.by/api/v3'
    'timeout' => 60 // по умолчанию 30 секунд
]);
```

## Требования

- PHP 8.1 или выше
- GuzzleHTTP 7.0 или выше