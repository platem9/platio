# Platio Payment — System Plugin для Joomla

Standalone system-плагин для Joomla 4.x / 5.x, обеспечивающий интеграцию с платёжной системой [Platio](https://platio.by). Позволяет создавать ссылки на оплату и обрабатывать webhook-уведомления через Platio API v3.

## Требования

- **Joomla**: 4.x или 5.x
- **PHP**: 8.1+
- **Расширение cURL** или поддержка HTTP-транспорта Joomla

## Установка

1. Упакуйте директорию `plg_system_platio` в ZIP-архив
2. В панели администрирования Joomla перейдите в **Система → Установка → Расширения**
3. Загрузите ZIP-архив
4. После установки перейдите в **Система → Управление → Плагины**
5. Найдите плагин **System - Platio Payment** и включите его

## Настройка

Перейдите в **Система → Управление → Плагины → System - Platio Payment** и заполните параметры:

| Параметр | Описание | Обязательный |
|----------|----------|:------------:|
| **API Token** | Bearer-токен из личного кабинета Platio | ✅ |
| **Shop ID** | Идентификатор магазина в системе Platio | ✅ |
| **API URL** | Базовый URL API (по умолчанию `https://platio.by/api/v3`) | ❌ |
| **Язык формы оплаты** | Язык платёжной формы (`ru` / `en`) | ❌ |
| **Callback Secret** | Опциональный секрет для проверки webhook (заголовок `X-Platio-Secret`) | ❌ |
| **Режим отладки** | Включить подробное логирование запросов/ответов API | ❌ |

## Использование

### Webhook URL

Укажите следующий URL в настройках магазина в личном кабинете Platio для получения уведомлений о платежах:

```
https://yoursite.com/index.php?option=com_platio&task=callback
```

Плагин обрабатывает POST-запросы с JSON-телом:

```json
{
  "id": 123,
  "amount": "1500.00",
  "currency": "rub",
  "uuid": "order-123",
  "payment_status": "success"
}
```

Значения `payment_status`: `success` или `cancel`.

При получении callback плагин вызывает событие Joomla `onPlatioPaymentCallback` с payload, что позволяет другим расширениям реагировать на уведомления.

### Создание платежа через URL

Для перенаправления пользователя на оплату используйте URL:

```
https://yoursite.com/index.php?option=com_platio&task=pay&amount=1500&currency=rub&description=Оплата+заказа&external_id=order-123&client=client@email.com
```

Параметры:

| Параметр | Описание | Обязательный |
|----------|----------|:------------:|
| `amount` | Сумма платежа | ✅ |
| `currency` | Валюта (`rub`, `byn`) | ✅ |
| `description` | Описание платежа | ❌ |
| `external_id` | Внешний ID заказа | ✅ |
| `client` | Email клиента | ❌ |

### Использование из кода (PHP)

Вы можете создать платёж программно из любого компонента или модуля Joomla:

```php
// Подключаем helper
require_once JPATH_PLUGINS . '/system/plg_system_platio/helpers/PlatioPayment.php';

try {
    $paymentUrl = PlatioPayment::createPaymentUrl(
        1500.00,           // сумма
        'rub',             // валюта
        'Оплата заказа №123', // описание
        'order-123',       // external_id
        'client@email.com' // email клиента (опционально)
    );

    // Перенаправление пользователя на страницу оплаты
    $app = Joomla\CMS\Factory::getApplication();
    $app->redirect($paymentUrl);
} catch (\RuntimeException $e) {
    // Обработка ошибки
    echo 'Ошибка создания платежа: ' . $e->getMessage();
}
```

### Обработка callback в своём плагине

Создайте плагин, который подписывается на событие `onPlatioPaymentCallback`:

```php
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;

class MyPaymentHandler extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return ['onPlatioPaymentCallback' => 'handlePayment'];
    }

    public function handlePayment(\Joomla\Event\Event $event): void
    {
        $payload = $event->getArgument(0);

        if ($payload['payment_status'] === 'success') {
            // Платёж успешен — обновить статус заказа
            $orderId = $payload['uuid'];
            $amount  = $payload['amount'];
            // ... ваша логика
        }

        if ($payload['payment_status'] === 'cancel') {
            // Платёж отменён
            // ... ваша логика
        }
    }
}
```

## Структура файлов

```
plg_system_platio/
├── plg_system_platio.xml           # Манифест плагина
├── services/
│   └── provider.php                # Service provider (Joomla 4+)
├── src/
│   └── Extension/
│       └── Platio.php              # Главный класс плагина
├── helpers/
│   ├── PlatioApi.php               # HTTP-клиент для Platio API
│   └── PlatioPayment.php           # Helper для создания платежей
├── language/
│   ├── en-GB/
│   │   └── plg_system_platio.ini   # Английская локализация
│   └── ru-RU/
│       └── plg_system_platio.ini   # Русская локализация
└── README.md
```

## API

### PlatioApi

HTTP-клиент для взаимодействия с Platio API v3.

```php
$api = new PlatioApi('https://platio.by/api/v3', 'your-token', true);

// Создать платёж
$result = $api->createPayment([
    'shop_id'     => 1,
    'amount'      => 1500.00,
    'currency'    => 'rub',
    'description' => 'Оплата заказа',
    'external_id' => 'order-123',
]);

// Получить информацию о платеже
$payment = $api->getPayment(124);
```

### PlatioPayment

Статический helper для быстрого создания платежей.

```php
$url = PlatioPayment::createPaymentUrl(1500.00, 'rub', 'Оплата', 'order-123', 'client@email.com');
```

## Логирование

Логи плагина записываются в файл `administrator/logs/plg_system_platio.log.php`.

- **Ошибки и предупреждения** логируются всегда
- **Отладочные сообщения** (запросы/ответы API) логируются только при включённом режиме отладки

## Troubleshooting

### Плагин не работает

1. Убедитесь, что плагин включён в **Система → Управление → Плагины**
2. Проверьте, заполнены ли обязательные параметры (API Token, Shop ID)
3. Включите режим отладки и проверьте лог-файл

### Webhook не приходит

1. Убедитесь, что Webhook URL указан в настройках магазина в ЛК Platio
2. Проверьте, что URL доступен извне (не закрыт файрволом)
3. Проверьте лог-файл на наличие ошибок

### Ошибка при создании платежа

1. Проверьте корректность API Token
2. Убедитесь, что Shop ID существует и активен
3. Включите режим отладки для просмотра запросов/ответов API

### Callback Secret не совпадает

Если вы используете Callback Secret, убедитесь, что Platio отправляет заголовок `X-Platio-Secret` с вашим секретным ключом.

## Лицензия

GNU General Public License version 2 or later.
