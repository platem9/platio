# Обзор Platio SDK

## Что такое Platio API v3

Platio API v3 — это REST API платёжной платформы [Platio](https://platio.by), позволяющей принимать онлайн-платежи и осуществлять банковские выплаты. API предоставляет полный набор инструментов для:

- Управления магазинами и их настройками
- Приёма платежей (карты, СБП)
- Оформления возвратов
- Осуществления банковских выплат
- Получения статистики и аналитики
- Управления уведомлениями

**Base URL**: `https://platio.by/api/v3`

## Аутентификация

Все запросы к API (кроме эндпоинтов авторизации) требуют заголовок `Authorization` с Bearer-токеном:

```
Authorization: Bearer {your-api-token}
```

### Получение токена

1. Войдите в [личный кабинет Platio](https://platio.by)
2. Перейдите в раздел настроек API
3. Скопируйте Bearer-токен

Токен передаётся при создании клиента SDK:

```php
// PHP
$client = new PlatioClient('your-api-token');
```

```go
// Go
client := platio.NewClient("your-api-token")
```

```python
# Python
client = PlatioClient(token="your-api-token")
```

```typescript
// Node.js
const client = new PlatioClient({ token: 'your-api-token' });
```

### Ошибки аутентификации

При невалидном или отсутствующем токене API возвращает `401 Unauthorized`:

```json
{
  "success": false,
  "message": "Unauthenticated"
}
```

## Пагинация

API поддерживает два типа пагинации, управляемых параметром `pagination_type`:

### Cursor-based пагинация (по умолчанию)

Оптимальна для бесконечной прокрутки и больших наборов данных. Использует курсор для навигации.

**Параметры запроса**:

| Параметр | Тип | Описание |
|----------|-----|----------|
| `pagination_type` | string | `cursor` (по умолчанию) |
| `per_page` | integer | Количество записей на страницу (1–100, по умолчанию 20) |
| `cursor` | string | Курсор для перехода к следующей/предыдущей странице |

**Формат ответа** (`meta`):

```json
{
  "per_page": 20,
  "next_cursor": "eyJpZCI6MTIzfQ",
  "prev_cursor": null,
  "has_more": true
}
```

### Page-based пагинация

Классическая постраничная пагинация с номерами страниц.

**Параметры запроса**:

| Параметр | Тип | Описание |
|----------|-----|----------|
| `pagination_type` | string | `page` |
| `per_page` | integer | Количество записей на страницу (1–100, по умолчанию 20) |
| `page` | integer | Номер страницы |

**Формат ответа** (`meta`):

```json
{
  "current_page": 1,
  "last_page": 10,
  "per_page": 20,
  "total": 195
}
```

## Общая архитектура SDK

Все SDK следуют единому архитектурному подходу:

```
SDK Client
├── Config           # Конфигурация (токен, base URL, таймаут)
├── HTTP Client      # HTTP-транспорт с обработкой ошибок
├── API Modules      # Модули для каждого ресурса API
│   ├── Shops        # Магазины
│   ├── Balances     # Балансы
│   ├── Payments     # Платежи
│   ├── Payouts      # Выплаты
│   ├── Statistics   # Статистика
│   └── Notifications # Уведомления
├── Models           # Типизированные модели данных
├── Exceptions       # Типизированные ошибки API
└── Webhook Handler  # Обработчик webhook-уведомлений
```

### Принципы

- **Единый интерфейс**: одинаковые названия методов и структура во всех SDK
- **Типизация**: все ответы API маппятся на типизированные модели
- **Обработка ошибок**: типизированные исключения (401, 404, 422, прочие HTTP-ошибки)
- **Конфигурируемость**: base URL, таймаут, HTTP-клиент
- **Минимум зависимостей**: Go SDK не имеет внешних зависимостей

## Формат ответов API

Все ответы API имеют единый формат:

### Успешный ответ

```json
{
  "success": true,
  "data": { ... },
  "meta": { ... }
}
```

### Ответ с ошибкой

```json
{
  "success": false,
  "message": "Описание ошибки"
}
```

### Ошибка валидации (422)

```json
{
  "success": false,
  "message": "Ошибка валидации",
  "errors": {
    "field_name": ["Сообщение об ошибке"]
  }
}
```

## Поддерживаемые эндпоинты

| # | Метод | Эндпоинт | Описание |
|---|-------|----------|----------|
| 1 | `GET` | `/shops` | Список магазинов |
| 2 | `PUT` | `/shops/{id}/payment-settings` | Настройки уведомлений платежей |
| 3 | `PUT` | `/shops/{id}/payout-settings` | Настройки уведомлений выплат |
| 4 | `GET` | `/shops/{id}/balances` | Балансы магазина |
| 5 | `GET` | `/payments` | Список платежей |
| 6 | `POST` | `/payments` | Создание платежа |
| 7 | `GET` | `/payments/{id}` | Информация о платеже |
| 8 | `PUT` | `/payments/{id}` | Возврат платежа |
| 9 | `GET` | `/payments/{id}/receipt` | Чеки по платежу |
| 10 | `GET` | `/payouts` | Список выплат |
| 11 | `POST` | `/payouts` | Создание выплаты |
| 12 | `GET` | `/payouts/{id}` | Информация о выплате |
| 13 | `GET` | `/statistics` | Общая статистика (KPI, график) |
| 14 | `GET` | `/statistics/breakdown` | Разбивка статистики |
| 15 | `GET` | `/notifications` | Список уведомлений |
| 16 | `PUT` | `/notifications/{id}/read` | Пометить уведомление как прочитанное |

> Подробное описание каждого эндпоинта см. в [API Reference](api-reference.md).

## Дальнейшее чтение

- [API Reference](api-reference.md) — полный справочник эндпоинтов
- [Webhook](webhook.md) — обработка webhook-уведомлений
- [PHP SDK](php-sdk.md) | [Go SDK](golang-sdk.md) | [Python SDK](python-sdk.md) | [Node.js SDK](nodejs-sdk.md)
- [WordPress модуль](wordpress-module.md) | [Битрикс модуль](bitrix-module.md) | [Joomla модуль](joomla-module.md)
