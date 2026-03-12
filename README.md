# Platio SDK & CMS Modules

Монорепозиторий SDK и CMS-модулей для интеграции с [Platio API v3](https://platio.by/api/v3) — платёжной платформой для приёма платежей и управления выплатами.

## 📦 Компоненты

### SDK

| Компонент | Язык | Установка | Документация |
|-----------|------|-----------|--------------|
| [PHP SDK](php/) | PHP 8.1+ | `composer require platio/sdk` | [docs/php-sdk.md](docs/php-sdk.md) |
| [Go SDK](golang/) | Go 1.21+ | `go get github.com/platio/sdk-go` | [docs/golang-sdk.md](docs/golang-sdk.md) |
| [Python SDK](python/) | Python 3.10+ | `pip install platio-sdk` | [docs/python-sdk.md](docs/python-sdk.md) |
| [Node.js SDK](nodejs/) | Node.js 18+ | `npm install @platio/sdk` | [docs/nodejs-sdk.md](docs/nodejs-sdk.md) |

### CMS-модули

| Компонент | Платформа | Документация |
|-----------|-----------|--------------|
| [WordPress / WooCommerce](cms/wordpress/) | WordPress 6.0+, WooCommerce 7.0+ | [docs/wordpress-module.md](docs/wordpress-module.md) |
| [1С-Битрикс](cms/bitrix/) | 1С-Битрикс (модуль sale) | [docs/bitrix-module.md](docs/bitrix-module.md) |
| [Joomla](cms/joomla/) | Joomla 4.x / 5.x | [docs/joomla-module.md](docs/joomla-module.md) |

## 🚀 Quick Start

### PHP

```php
use Platio\Sdk\PlatioClient;

$client = new PlatioClient('your-api-token');
$shops = $client->shops()->list();

$payment = $client->payments()->create([
    'shop_id' => 1, 'amount' => 1500.00,
    'currency' => 'rub', 'description' => 'Заказ №123',
]);
```

### Go

```go
import "github.com/platio/sdk-go/platio"

client := platio.NewClient("your-api-token")
shops, _ := client.Shops.List(ctx)

payment, _ := client.Payments.Create(ctx, platio.CreatePaymentRequest{
    ShopID: 1, Amount: 1500.00, Currency: "rub", Description: "Заказ №123",
})
```

### Python

```python
from platio import PlatioClient

client = PlatioClient(token="your-api-token")
shops = client.shops.list()

response = client.payments.create({
    "shop_id": 1, "amount": 1500.00,
    "currency": "rub", "description": "Заказ №123",
})
```

### Node.js

```typescript
import { PlatioClient } from '@platio/sdk';

const client = new PlatioClient({ token: 'your-api-token' });
const { data: shops } = await client.shops.list();

const { data: payment } = await client.payments.create({
    shop_id: 1, amount: 1500.00, currency: 'rub', description: 'Заказ №123',
});
```

## 📚 Документация

| Раздел | Описание |
|--------|----------|
| [Обзор](docs/overview.md) | Архитектура, аутентификация, пагинация |
| [API Reference](docs/api-reference.md) | Полный справочник API эндпоинтов |
| [Webhook](docs/webhook.md) | Обработка webhook-уведомлений |
| [PHP SDK](docs/php-sdk.md) | Документация PHP SDK |
| [Go SDK](docs/golang-sdk.md) | Документация Go SDK |
| [Python SDK](docs/python-sdk.md) | Документация Python SDK |
| [Node.js SDK](docs/nodejs-sdk.md) | Документация Node.js SDK |
| [WordPress модуль](docs/wordpress-module.md) | Интеграция с WooCommerce |
| [Битрикс модуль](docs/bitrix-module.md) | Интеграция с 1С-Битрикс |
| [Joomla модуль](docs/joomla-module.md) | Интеграция с Joomla |

## 🔑 Аутентификация

Все SDK используют Bearer-токен для авторизации. Токен можно получить в [личном кабинете Platio](https://platio.by).

```
Authorization: Bearer {your-api-token}
```

## 🔗 Ссылки

- **API Base URL**: `https://platio.by/api/v3`
- **Личный кабинет**: [https://platio.by](https://platio.by)
- **OpenAPI-спецификация**: [openapi-v3.yaml](openapi-v3.yaml)

## 📄 Лицензия

MIT
