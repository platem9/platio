# Go SDK — Platio

Go SDK для работы с [Platio API v3](https://platio.by/api/v3).

## Требования

- **Go** 1.21+
- Только стандартная библиотека (без внешних зависимостей)

## Установка

```bash
go get github.com/platio/sdk-go
```

## Конфигурация

Клиент поддерживает настройку через functional options:

```go
import (
    "time"
    "net/http"

    "github.com/platio/sdk-go/platio"
)

// Базовая инициализация
client := platio.NewClient("your-api-token")

// С кастомными параметрами
client := platio.NewClient("your-api-token",
    platio.WithBaseURL("https://platio.by/api/v3"),
    platio.WithTimeout(60*time.Second),
)

// С кастомным HTTP-клиентом
httpClient := &http.Client{
    Timeout: 10 * time.Second,
    Transport: &http.Transport{
        MaxIdleConns: 10,
    },
}
client := platio.NewClient("your-api-token",
    platio.WithHTTPClient(httpClient),
)
```

**Доступные опции**:

| Опция | Описание |
|-------|----------|
| `WithBaseURL(url)` | Базовый URL API (по умолчанию `https://platio.by/api/v3`) |
| `WithTimeout(d)` | Таймаут HTTP-запроса (по умолчанию 30 секунд) |
| `WithHTTPClient(c)` | Кастомный `*http.Client` |

---

## Магазины (Shops)

### Список магазинов

```go
ctx := context.Background()

shops, err := client.Shops.List(ctx)
if err != nil {
    log.Fatal(err)
}

for _, shop := range shops {
    fmt.Printf("#%d: %s (%s)\n", shop.ID, shop.Title, shop.StatusText)
}
```

### Настройки уведомлений о платежах

```go
t := true
err := client.Shops.UpdatePaymentSettings(ctx, shopID, platio.UpdatePaymentSettingsRequest{
    CallbackPaymentURL: "https://example.com/callback/payment",
    CallbackEvents: &platio.CallbackEvents{
        PaymentSucceeded: &t,
        PaymentCanceled:  &t,
        RefundSucceeded:  &t,
        RefundCanceled:   &t,
    },
})
```

### Настройки уведомлений о выплатах

```go
t := true
err := client.Shops.UpdatePayoutSettings(ctx, shopID, platio.UpdatePayoutSettingsRequest{
    CallbackPayoutURL: "https://example.com/callback/payout",
    CallbackEvents: &platio.PayoutCallbackEvents{
        PayoutSucceeded: &t,
        PayoutCanceled:  &t,
        PayoutPending:   &t,
        PayoutFailed:    &t,
    },
})
```

---

## Балансы (Balances)

```go
balances, err := client.Balances.GetByShop(ctx, shopID)
if err != nil {
    log.Fatal(err)
}

for _, b := range balances {
    fmt.Printf("%s: баланс %s, доступно %s, холд %s\n",
        b.Currency, b.Balance, b.Available, b.Hold)
}
```

---

## Платежи (Payments)

### Список платежей

```go
shopID := 1
status := 3

result, err := client.Payments.List(ctx, &platio.PaymentFilters{
    ShopID:        &shopID,
    Status:        &status,
    DateFrom:      "2026-01-01",
    DateTo:        "2026-01-31",
    PaymentMethod: "card",
})
if err != nil {
    log.Fatal(err)
}

for _, p := range result.Data {
    fmt.Printf("Платёж #%d: %s %s — %s\n", p.ID, p.Amount, p.Currency, p.StatusText)
}
```

### Создание платежа

```go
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
if err != nil {
    log.Fatal(err)
}

fmt.Printf("Payment ID: %d, URL: %s\n", payment.ID, payment.PaymentURL)
```

### Информация о платеже

```go
detail, err := client.Payments.Get(ctx, 123)
if err != nil {
    log.Fatal(err)
}

fmt.Printf("Статус: %s, Комиссия: %s\n", detail.StatusText, detail.Commission)
```

### Возврат платежа

```go
err := client.Payments.Refund(ctx, 123)
```

### Чеки по платежу

```go
receipts, err := client.Payments.GetReceipts(ctx, 123)
for _, r := range receipts {
    fmt.Printf("Чек #%d: %s — %s\n", r.ID, r.Type, r.Status)
}
```

---

## Выплаты (Payouts)

### Список выплат

```go
shopID := 1
result, err := client.Payouts.List(ctx, &platio.PayoutFilters{
    ShopID: &shopID,
})

for _, p := range result.Data {
    fmt.Printf("Выплата #%d: %s %s — %s\n", p.ID, p.Amount, p.Currency, p.StatusText)
}
```

### Создание выплаты

```go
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
```

### Информация о выплате

```go
detail, err := client.Payouts.Get(ctx, 45)
fmt.Printf("Статус: %s, Получатель: %s\n", detail.StatusText, detail.Recipient)
```

---

## Статистика (Statistics)

### Общая статистика

```go
stats, err := client.Statistics.Get(ctx, platio.StatisticsParams{
    ShopID:   1,
    DateFrom: "2026-01-01",
    DateTo:   "2026-01-31",
    Timezone: "Europe/Moscow",
    GroupBy:  "day",
})

fmt.Printf("Оборот: %.2f\n", stats.KPI.Turnover)
fmt.Printf("Доход: %.2f\n", stats.KPI.Income)
fmt.Printf("Средний чек: %.2f\n", stats.KPI.AverageCheck)
fmt.Printf("Конверсия: %.1f%%\n", stats.KPI.ConversionRate)

for _, day := range stats.DailyStats {
    fmt.Printf("%s: %d платежей на сумму %.2f\n",
        day.Date, day.ProcessedCount, day.TotalAmount)
}
```

### Разбивка статистики

```go
breakdown, err := client.Statistics.Breakdown(ctx, platio.BreakdownParams{
    ShopID:   1,
    DateFrom: "2026-01-01",
    DateTo:   "2026-01-31",
})

for _, item := range breakdown.ByStatus {
    fmt.Printf("%s: %d платежей, %.2f руб.\n", item.Label, item.Count, item.Amount)
}

for _, item := range breakdown.ByMethod {
    fmt.Printf("%s: %d платежей, %.2f руб.\n", item.Label, item.Count, item.Amount)
}
```

---

## Уведомления (Notifications)

### Список уведомлений

```go
unread := true
result, err := client.Notifications.List(ctx, &platio.NotificationFilters{
    UnreadOnly: &unread,
})

for _, n := range result.Items {
    fmt.Printf("[%s] %s\n", n.CreatedAt, n.UserText)
}
```

### Отметка как прочитанного

```go
err := client.Notifications.MarkAsRead(ctx, "9a789c0b-1234-5678-90ab-cdef12345678")
```

---

## Обработка Webhook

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

    fmt.Printf("Payment ID: %d, Status: %s, UUID: %s\n",
        payload.ID, payload.PaymentStatus, payload.UUID)

    if payload.IsSuccess() {
        // Платёж успешно оплачен
        fmt.Printf("Платёж %d на сумму %s %s успешен\n",
            payload.ID, payload.Amount, payload.Currency)
    }

    if payload.IsCanceled() {
        // Платёж отменён
        fmt.Printf("Платёж %d отменён\n", payload.ID)
    }

    w.WriteHeader(http.StatusOK)
}

func main() {
    http.HandleFunc("/webhook/payment", webhookHandler)
    log.Fatal(http.ListenAndServe(":8080", nil))
}
```

> Подробнее о webhook см. [Webhook документацию](webhook.md).

---

## Обработка ошибок

SDK предоставляет типизированные ошибки и вспомогательные функции для их проверки:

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

**Вспомогательные функции**:

| Функция | Описание |
|---------|----------|
| `platio.IsAuthError(err)` | Ошибка аутентификации (401) |
| `platio.IsValidationError(err)` | Ошибка валидации (422) |
| `platio.IsNotFoundError(err)` | Ресурс не найден (404) |
| `platio.IsApiError(err)` | Любая ошибка API |
| `platio.GetApiError(err)` | Получить структуру `ApiError` с деталями |

---

## См. также

- [Обзор](overview.md) — архитектура и общие принципы
- [API Reference](api-reference.md) — полный справочник эндпоинтов
- [Webhook](webhook.md) — обработка уведомлений
- [Исходный код Go SDK](../golang/)
