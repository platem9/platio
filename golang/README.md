# Platio Go SDK

Go SDK для работы с [Platio API v3](https://platio.by/api/v3).

## Установка

```bash
go get github.com/platio/sdk-go
```

## Требования

- Go 1.21+
- Только стандартная библиотека (без внешних зависимостей)

## Quick Start

```go
package main

import (
    "context"
    "fmt"
    "log"
    "time"

    "github.com/platio/sdk-go/platio"
)

func main() {
    // Создание клиента с токеном из личного кабинета
    client := platio.NewClient("your-api-token",
        platio.WithBaseURL("https://platio.by/api/v3"),
        platio.WithTimeout(30*time.Second),
    )

    ctx := context.Background()

    // Получение списка магазинов
    shops, err := client.Shops.List(ctx)
    if err != nil {
        log.Fatal(err)
    }
    for _, shop := range shops {
        fmt.Printf("Магазин: %s (ID: %d)\n", shop.Title, shop.ID)
    }
}
```

## Аутентификация

Токен получается в личном кабинете Platio. Передайте его при создании клиента:

```go
client := platio.NewClient("your-api-token")
```

## API

### Магазины (Shops)

```go
// Список магазинов
shops, err := client.Shops.List(ctx)

// Обновление настроек уведомлений о платежах
t := true
err := client.Shops.UpdatePaymentSettings(ctx, shopID, platio.UpdatePaymentSettingsRequest{
    CallbackPaymentURL: "https://example.com/callback/payment",
    CallbackEvents: &platio.CallbackEvents{
        PaymentSucceeded: &t,
        PaymentCanceled:  &t,
    },
})

// Обновление настроек уведомлений о выплатах
err := client.Shops.UpdatePayoutSettings(ctx, shopID, platio.UpdatePayoutSettingsRequest{
    CallbackPayoutURL: "https://example.com/callback/payout",
    CallbackEvents: &platio.PayoutCallbackEvents{
        PayoutSucceeded: &t,
        PayoutCanceled:  &t,
    },
})
```

### Балансы (Balances)

```go
// Получение балансов магазина
balances, err := client.Balances.GetByShop(ctx, shopID)
for _, b := range balances {
    fmt.Printf("Валюта: %s, Баланс: %s, Доступно: %s\n", b.Currency, b.Balance, b.Available)
}
```

### Платежи (Payments)

```go
// Список платежей с фильтрами
shopID := 1
status := 3
result, err := client.Payments.List(ctx, &platio.PaymentFilters{
    ShopID:   &shopID,
    Status:   &status,
    DateFrom: "2026-01-01",
    DateTo:   "2026-03-12",
})
for _, p := range result.Data {
    fmt.Printf("Платёж #%d: %s %s\n", p.ID, p.Amount, p.Currency)
}

// Создание платежа
payment, err := client.Payments.Create(ctx, platio.CreatePaymentRequest{
    ShopID:      1,
    Amount:      1500.00,
    Currency:    "rub",
    Description: "Оплата заказа №123",
    Client:      "client@email.com",
    ExternalID:  "order-123",
    Items: []platio.CreatePaymentItem{
        {
            Description:    "Товар 1",
            Quantity:       2,
            Price:          750.00,
            VatCode:        1,
            PaymentSubject: 1,
            PaymentMode:    1,
        },
    },
})
fmt.Printf("Payment ID: %d, URL: %s\n", payment.ID, payment.PaymentURL)

// Детали платежа
detail, err := client.Payments.Get(ctx, 123)

// Возврат платежа
err := client.Payments.Refund(ctx, 123)

// Чеки платежа
receipts, err := client.Payments.GetReceipts(ctx, 123)
```

### Выплаты (Payouts)

```go
// Список выплат
result, err := client.Payouts.List(ctx, &platio.PayoutFilters{
    ShopID: &shopID,
})

// Создание выплаты
payout, err := client.Payouts.Create(ctx, platio.CreatePayoutRequest{
    ShopID:         1,
    Amount:         50000.00,
    Currency:       "rub",
    BIC:            "044525225",
    INN:            "7707083893",
    BankName:       "Сбербанк",
    Recipient:      "ООО Ромашка",
    PaymentAccount: "40702810900000001234",
})
fmt.Printf("Payout ID: %d\n", payout.ID)

// Детали выплаты
detail, err := client.Payouts.Get(ctx, 45)
```

### Статистика (Statistics)

```go
// Общая статистика
stats, err := client.Statistics.Get(ctx, platio.StatisticsParams{
    ShopID:   1,
    DateFrom: "2026-03-01",
    DateTo:   "2026-03-12",
    Timezone: "Europe/Moscow",
    GroupBy:  "day",
})
fmt.Printf("Оборот: %.2f, Доход: %.2f\n", stats.KPI.Turnover, stats.KPI.Income)

// Разбивка статистики
breakdown, err := client.Statistics.Breakdown(ctx, platio.BreakdownParams{
    ShopID:   1,
    DateFrom: "2026-03-01",
    DateTo:   "2026-03-12",
})
for _, item := range breakdown.ByStatus {
    fmt.Printf("%s: %d платежей, %.2f сумма\n", item.Label, item.Count, item.Amount)
}
```

### Уведомления (Notifications)

```go
// Список уведомлений
unread := true
result, err := client.Notifications.List(ctx, &platio.NotificationFilters{
    UnreadOnly: &unread,
})
for _, n := range result.Items {
    fmt.Printf("[%s] %s\n", n.CreatedAt, n.UserText)
}

// Отметить как прочитанное
err := client.Notifications.MarkAsRead(ctx, "9a789c0b-1234-5678-90ab-cdef12345678")
```

## Обработка Webhook

Platio отправляет POST-запрос на ваш callback URL при изменении статуса платежа:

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

    fmt.Printf("Payment ID: %d, Status: %s\n", payload.ID, payload.PaymentStatus)

    if payload.IsSuccess() {
        // Платёж успешно оплачен
        fmt.Printf("Платёж %d на сумму %s %s успешно оплачен\n",
            payload.ID, payload.Amount, payload.Currency)
    }

    if payload.IsCanceled() {
        // Платёж отменён
        fmt.Printf("Платёж %d отменён\n", payload.ID)
    }

    w.WriteHeader(http.StatusOK)
}

func main() {
    http.HandleFunc("/webhook", webhookHandler)
    log.Fatal(http.ListenAndServe(":8080", nil))
}
```

### Формат Webhook payload

```json
{
  "id": 123,
  "amount": "1500.00",
  "currency": "rub",
  "uuid": "order-123",
  "payment_status": "success"
}
```

- `payment_status`: `"success"` или `"cancel"`

## Обработка ошибок

SDK предоставляет типизированные ошибки API:

```go
shops, err := client.Shops.List(ctx)
if err != nil {
    if platio.IsAuthError(err) {
        log.Fatal("Неверный токен авторизации")
    }
    if platio.IsValidationError(err) {
        apiErr := platio.GetApiError(err)
        for field, messages := range apiErr.ValidationErrors {
            fmt.Printf("Поле %s: %v\n", field, messages)
        }
    }
    if platio.IsNotFoundError(err) {
        log.Println("Ресурс не найден")
    }
    if platio.IsApiError(err) {
        apiErr := platio.GetApiError(err)
        log.Printf("API ошибка %d: %s\n", apiErr.StatusCode, apiErr.Message)
    }
    log.Fatal(err)
}
```

## Functional Options

Клиент поддерживает настройку через functional options:

```go
// Кастомный base URL
client := platio.NewClient("token", platio.WithBaseURL("https://dev.mulenpay.ru/api/v3"))

// Кастомный таймаут
client := platio.NewClient("token", platio.WithTimeout(60*time.Second))

// Кастомный HTTP клиент
httpClient := &http.Client{
    Timeout: 10 * time.Second,
    Transport: &http.Transport{
        MaxIdleConns: 10,
    },
}
client := platio.NewClient("token", platio.WithHTTPClient(httpClient))
```

## Лицензия

MIT
