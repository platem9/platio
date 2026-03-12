# Joomla модуль — Platio Payment (System Plugin)

Standalone system-плагин для Joomla 4.x / 5.x, обеспечивающий интеграцию с платёжной системой [Platio](https://platio.by). Позволяет создавать ссылки на оплату и обрабатывать webhook-уведомления через Platio API v3.

## Требования

- **Joomla** 4.x или 5.x
- **PHP** 8.1+
- Расширение **cURL** или поддержка HTTP-транспорта Joomla

## Установка через менеджер расширений

1. Упакуйте директорию `plg_system_platio` в ZIP-архив
2. В панели администрирования Joomla: **Система** > **Установка** > **Расширения**
3. Загрузите ZIP-архив
4. Перейдите в **Система** > **Управление** > **Плагины**
5. Найдите **System - Platio Payment** и включите его

## Настройка плагина

Откройте **Система** > **Управление** > **Плагины** > **System - Platio Payment**:

| Параметр | Описание | Обязательный |
|----------|----------|:------------:|
| **API Token** | Bearer-токен из ЛК Platio | ✅ |
| **Shop ID** | Идентификатор магазина в Platio | ✅ |
| **API URL** | Базовый URL API (по умолчанию `https://platio.by/api/v3`) | ❌ |
| **Язык формы** | Язык платёжной формы (`ru` / `en`) | ❌ |
| **Callback Secret** | Секрет для проверки webhook (`X-Platio-Secret`) | ❌ |
| **Режим отладки** | Подробное логирование | ❌ |

## Webhook URL

Укажите в настройках магазина в ЛК Platio:

```
https://yoursite.com/index.php?option=com_platio&task=callback
```

Плагин обрабатывает POST-запросы с JSON-телом и вызывает событие Joomla `onPlatioPaymentCallback`.

## Использование из кода (PlatioPayment)

```php
require_once JPATH_PLUGINS . '/system/plg_system_platio/helpers/PlatioPayment.php';

try {
    $paymentUrl = PlatioPayment::createPaymentUrl(
        1500.00,               // сумма
        'rub',                 // валюта
        'Оплата заказа №123',  // описание
        'order-123',           // external_id
        'client@email.com'     // email (опционально)
    );

    $app = Joomla\CMS\Factory::getApplication();
    $app->redirect($paymentUrl);
} catch (\RuntimeException $e) {
    echo 'Ошибка: ' . $e->getMessage();
}
```

## Создание платежа через URL

```
https://yoursite.com/index.php?option=com_platio&task=pay&amount=1500&currency=rub&description=Оплата&external_id=order-123&client=client@email.com
```

| Параметр | Описание | Обязательный |
|----------|----------|:------------:|
| `amount` | Сумма платежа | ✅ |
| `currency` | Валюта (`rub`, `byn`) | ✅ |
| `description` | Описание | ❌ |
| `external_id` | Внешний ID заказа | ✅ |
| `client` | Email клиента | ❌ |

## Интеграция с компонентами

### Обработка callback в своём плагине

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
            $orderId = $payload['uuid'];
            $amount  = $payload['amount'];
            // Обновить статус заказа
        }

        if ($payload['payment_status'] === 'cancel') {
            $orderId = $payload['uuid'];
            // Обработать отмену
        }
    }
}
```

### PlatioApi — прямое взаимодействие

```php
require_once JPATH_PLUGINS . '/system/plg_system_platio/helpers/PlatioApi.php';

$api = new PlatioApi('https://platio.by/api/v3', 'your-token', true);

$result = $api->createPayment([
    'shop_id'     => 1,
    'amount'      => 1500.00,
    'currency'    => 'rub',
    'description' => 'Оплата заказа',
    'external_id' => 'order-123',
]);

$payment = $api->getPayment(124);
```

## Логирование

Логи записываются в `administrator/logs/plg_system_platio.log.php`:

- **Ошибки и предупреждения** — всегда
- **Отладочные сообщения** — только при включённом режиме отладки

## Структура файлов

```
plg_system_platio/
├── plg_system_platio.xml           # Манифест плагина
├── services/
│   └── provider.php                # Service provider (Joomla 4+)
├── src/Extension/
│   └── Platio.php                  # Главный класс плагина
├── helpers/
│   ├── PlatioApi.php               # HTTP-клиент для API
│   └── PlatioPayment.php           # Helper создания платежей
├── language/
│   ├── en-GB/plg_system_platio.ini
│   └── ru-RU/plg_system_platio.ini
└── README.md
```

## Troubleshooting

### Плагин не работает

1. Убедитесь, что плагин включён в **Система** > **Управление** > **Плагины**
2. Проверьте обязательные параметры (API Token, Shop ID)
3. Включите режим отладки и проверьте лог-файл

### Webhook не приходит

1. Проверьте Webhook URL в ЛК Platio
2. Убедитесь, что URL доступен извне
3. Проверьте лог-файл на ошибки

### Ошибка при создании платежа

1. Проверьте API Token
2. Убедитесь, что Shop ID существует и активен
3. Включите режим отладки

### Callback Secret не совпадает

Если используете Callback Secret, убедитесь, что Platio отправляет заголовок `X-Platio-Secret` с вашим ключом.

## См. также

- [Обзор](overview.md) — архитектура и общие принципы
- [Webhook](webhook.md) — общая документация по webhook
- [API Reference](api-reference.md) — полный справочник API
- [Исходный код плагина](../cms/joomla/plg_system_platio/)
