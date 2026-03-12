package platio

import (
	"encoding/json"
	"testing"
)

func TestShopUnmarshal(t *testing.T) {
	data := `{
		"id": 1,
		"title": "Мой магазин",
		"url": "https://myshop.com",
		"status": 1,
		"status_text": "Работает",
		"allow_payments": true,
		"allow_payouts": false
	}`

	var shop Shop
	if err := json.Unmarshal([]byte(data), &shop); err != nil {
		t.Fatalf("failed to unmarshal: %v", err)
	}

	if shop.ID != 1 {
		t.Errorf("expected ID 1, got %d", shop.ID)
	}
	if shop.Title != "Мой магазин" {
		t.Errorf("expected title 'Мой магазин', got %q", shop.Title)
	}
	if !shop.AllowPayments {
		t.Error("expected AllowPayments true")
	}
	if shop.AllowPayouts {
		t.Error("expected AllowPayouts false")
	}
}

func TestBalanceUnmarshal(t *testing.T) {
	data := `{
		"shop_id": 1,
		"currency": "rub",
		"type": "Основной",
		"balance": "15000.50",
		"hold": "2000.00",
		"available": "13000.50"
	}`

	var balance Balance
	if err := json.Unmarshal([]byte(data), &balance); err != nil {
		t.Fatalf("failed to unmarshal: %v", err)
	}

	if balance.ShopID != 1 {
		t.Errorf("expected ShopID 1, got %d", balance.ShopID)
	}
	if balance.Balance != "15000.50" {
		t.Errorf("expected balance '15000.50', got %q", balance.Balance)
	}
	if balance.Available != "13000.50" {
		t.Errorf("expected available '13000.50', got %q", balance.Available)
	}
}

func TestPaymentUnmarshal(t *testing.T) {
	data := `{
		"id": 123,
		"shop_id": 1,
		"shop_title": "Мой магазин",
		"uuid": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
		"external_id": "order-123",
		"client": "client@email.com",
		"amount": "1500.00",
		"currency": "rub",
		"status": 3,
		"status_text": "Обработан",
		"payment_method": "card",
		"description": "Оплата заказа",
		"created_at": "2026-03-10T12:00:00Z",
		"paid_date": "2026-03-10T12:05:00Z"
	}`

	var payment Payment
	if err := json.Unmarshal([]byte(data), &payment); err != nil {
		t.Fatalf("failed to unmarshal: %v", err)
	}

	if payment.ID != 123 {
		t.Errorf("expected ID 123, got %d", payment.ID)
	}
	if payment.Amount != "1500.00" {
		t.Errorf("expected amount '1500.00', got %q", payment.Amount)
	}
	if payment.PaymentMethod == nil {
		t.Fatal("expected PaymentMethod to be non-nil")
	}
	if *payment.PaymentMethod != "card" {
		t.Errorf("expected 'card', got %q", *payment.PaymentMethod)
	}
	if payment.PaidDate == nil {
		t.Fatal("expected PaidDate to be non-nil")
	}
}

func TestPaymentNullableFields(t *testing.T) {
	data := `{
		"id": 100,
		"shop_id": 1,
		"shop_title": "Shop",
		"uuid": "test-uuid",
		"external_id": "",
		"client": "",
		"amount": "500.00",
		"currency": "rub",
		"status": 0,
		"status_text": "Создан",
		"payment_method": null,
		"description": "test",
		"created_at": "2026-03-10T12:00:00Z",
		"paid_date": null
	}`

	var payment Payment
	if err := json.Unmarshal([]byte(data), &payment); err != nil {
		t.Fatalf("failed to unmarshal: %v", err)
	}

	if payment.PaymentMethod != nil {
		t.Errorf("expected PaymentMethod nil, got %v", *payment.PaymentMethod)
	}
	if payment.PaidDate != nil {
		t.Errorf("expected PaidDate nil, got %v", *payment.PaidDate)
	}
}

func TestPayoutDetailUnmarshal(t *testing.T) {
	data := `{
		"id": 45,
		"shop_id": 1,
		"shop_title": "Мой магазин",
		"amount": "50000.00",
		"currency": "rub",
		"status": 2,
		"status_text": "Выплачена",
		"recipient": "ООО Ромашка",
		"payment_account": "40702810900000001234",
		"bank_name": "Сбербанк",
		"created_at": "2026-03-09T10:00:00Z",
		"bic": "044525225",
		"inn": "7707083893",
		"payment_purpose": "Перечисление денежных средств по договору",
		"commission": "500.00",
		"paid_date": "2026-03-09T14:00:00Z"
	}`

	var payout PayoutDetail
	if err := json.Unmarshal([]byte(data), &payout); err != nil {
		t.Fatalf("failed to unmarshal: %v", err)
	}

	if payout.BIC != "044525225" {
		t.Errorf("expected BIC '044525225', got %q", payout.BIC)
	}
	if payout.Commission == nil || *payout.Commission != "500.00" {
		t.Errorf("expected commission '500.00', got %v", payout.Commission)
	}
}

func TestCreatePaymentRequestMarshal(t *testing.T) {
	req := CreatePaymentRequest{
		ShopID:      1,
		Amount:      1500.00,
		Currency:    "rub",
		Description: "Оплата заказа №123",
		Client:      "client@email.com",
		ExternalID:  "order-123",
		Items: []CreatePaymentItem{
			{
				Description:    "Товар 1",
				Quantity:       2,
				Price:          750.00,
				VatCode:        1,
				PaymentSubject: 1,
				PaymentMode:    1,
			},
		},
	}

	data, err := json.Marshal(req)
	if err != nil {
		t.Fatalf("failed to marshal: %v", err)
	}

	var decoded map[string]interface{}
	if err := json.Unmarshal(data, &decoded); err != nil {
		t.Fatalf("failed to unmarshal: %v", err)
	}

	if decoded["shop_id"].(float64) != 1 {
		t.Errorf("expected shop_id 1, got %v", decoded["shop_id"])
	}
	if decoded["amount"].(float64) != 1500.00 {
		t.Errorf("expected amount 1500, got %v", decoded["amount"])
	}

	items, ok := decoded["items"].([]interface{})
	if !ok || len(items) != 1 {
		t.Error("expected 1 item")
	}
}

func TestCreatePayoutRequestMarshal(t *testing.T) {
	req := CreatePayoutRequest{
		ShopID:         1,
		Amount:         50000.00,
		Currency:       "rub",
		BIC:            "044525225",
		INN:            "7707083893",
		BankName:       "Сбербанк",
		Recipient:      "ООО Ромашка",
		PaymentAccount: "40702810900000001234",
	}

	data, err := json.Marshal(req)
	if err != nil {
		t.Fatalf("failed to marshal: %v", err)
	}

	var decoded map[string]interface{}
	if err := json.Unmarshal(data, &decoded); err != nil {
		t.Fatalf("failed to unmarshal: %v", err)
	}

	if decoded["bic"].(string) != "044525225" {
		t.Errorf("expected bic '044525225', got %v", decoded["bic"])
	}
	if decoded["inn"].(string) != "7707083893" {
		t.Errorf("expected inn '7707083893', got %v", decoded["inn"])
	}
}

func TestCursorPaginationMetaUnmarshal(t *testing.T) {
	data := `{
		"per_page": 20,
		"next_cursor": "eyJpZCI6MTIzfQ",
		"prev_cursor": null,
		"has_more": true
	}`

	var meta CursorPaginationMeta
	if err := json.Unmarshal([]byte(data), &meta); err != nil {
		t.Fatalf("failed to unmarshal: %v", err)
	}

	if meta.PerPage != 20 {
		t.Errorf("expected per_page 20, got %d", meta.PerPage)
	}
	if meta.NextCursor == nil || *meta.NextCursor != "eyJpZCI6MTIzfQ" {
		t.Errorf("expected next_cursor, got %v", meta.NextCursor)
	}
	if meta.PrevCursor != nil {
		t.Error("expected prev_cursor to be nil")
	}
	if !meta.HasMore {
		t.Error("expected has_more true")
	}
}

func TestPagePaginationMetaUnmarshal(t *testing.T) {
	data := `{
		"current_page": 1,
		"last_page": 10,
		"per_page": 20,
		"total": 195
	}`

	var meta PagePaginationMeta
	if err := json.Unmarshal([]byte(data), &meta); err != nil {
		t.Fatalf("failed to unmarshal: %v", err)
	}

	if meta.CurrentPage != 1 {
		t.Errorf("expected current_page 1, got %d", meta.CurrentPage)
	}
	if meta.Total != 195 {
		t.Errorf("expected total 195, got %d", meta.Total)
	}
}

func TestNotificationUnmarshal(t *testing.T) {
	data := `{
		"id": "9a789c0b-1234-5678-90ab-cdef12345678",
		"user_text": "Успешная выплата на сумму 1000.00 RUB",
		"read_at": null,
		"created_at": "2026-03-12T10:00:00Z"
	}`

	var n Notification
	if err := json.Unmarshal([]byte(data), &n); err != nil {
		t.Fatalf("failed to unmarshal: %v", err)
	}

	if n.ID != "9a789c0b-1234-5678-90ab-cdef12345678" {
		t.Errorf("expected UUID id, got %q", n.ID)
	}
	if n.ReadAt != nil {
		t.Error("expected ReadAt to be nil")
	}
}

func TestApiErrorError(t *testing.T) {
	err := &ApiError{
		StatusCode: 401,
		Message:    "Unauthenticated",
	}
	expected := "platio API error 401: Unauthenticated"
	if err.Error() != expected {
		t.Errorf("expected %q, got %q", expected, err.Error())
	}
}

func TestApiErrorWithValidation(t *testing.T) {
	err := &ApiError{
		StatusCode: 422,
		Message:    "Ошибка валидации",
		ValidationErrors: map[string][]string{
			"email": {"Поле email обязательно"},
		},
	}
	s := err.Error()
	if s == "" {
		t.Error("expected non-empty error string")
	}
	// Should contain "validation errors"
	if !contains(s, "validation errors") {
		t.Errorf("expected error to contain 'validation errors', got %q", s)
	}
}

func contains(s, substr string) bool {
	return len(s) >= len(substr) && searchSubstring(s, substr)
}

func searchSubstring(s, sub string) bool {
	for i := 0; i <= len(s)-len(sub); i++ {
		if s[i:i+len(sub)] == sub {
			return true
		}
	}
	return false
}

func TestStatisticsUnmarshal(t *testing.T) {
	data := `{
		"kpi": {
			"turnover": 150000.00,
			"income": 145000.00,
			"average_check": 1500.00,
			"payments_total": 100,
			"payments_created": 120,
			"refunds_total": 5000.00,
			"refunds_count": 3,
			"refunds_rate": 3.0,
			"conversion_rate": 83.3,
			"balance": 50000.00,
			"balance_available_simple": 48000.00,
			"available_for_withdrawal": 45000.00,
			"turnover_change": 10.5,
			"income_change": 8.2,
			"average_check_change": -2.1,
			"payments_total_change": 5.0,
			"refunds_total_change": 0.0
		},
		"daily_stats": [
			{
				"date": "12.03.2026",
				"created_count": 10,
				"processed_count": 8,
				"total_amount": 15000.00,
				"commission_amount": 450.00,
				"net_amount": 14550.00,
				"commission_rate": 3.0,
				"refunds_amount": 0.00,
				"error_amount": 0.00
			}
		],
		"withdrawals": [],
		"withdrawals_pagination": {
			"current_page": 1,
			"last_page": 1,
			"per_page": 10,
			"total": 0
		},
		"period": {
			"from": "2026-03-01",
			"to": "2026-03-12",
			"timezone": "Europe/Moscow"
		},
		"shop": {
			"id": 1,
			"name": "Мой магазин"
		}
	}`

	var stats Statistics
	if err := json.Unmarshal([]byte(data), &stats); err != nil {
		t.Fatalf("failed to unmarshal: %v", err)
	}

	if stats.KPI == nil {
		t.Fatal("expected KPI to be non-nil")
	}
	if stats.KPI.Turnover != 150000.00 {
		t.Errorf("expected turnover 150000, got %f", stats.KPI.Turnover)
	}
	if len(stats.DailyStats) != 1 {
		t.Errorf("expected 1 daily stat, got %d", len(stats.DailyStats))
	}
	if stats.Period == nil || stats.Period.Timezone != "Europe/Moscow" {
		t.Error("expected period timezone Europe/Moscow")
	}
}

func TestBreakdownUnmarshal(t *testing.T) {
	data := `{
		"by_status": [
			{"label": "Обработан", "count": 80, "amount": 120000.00}
		],
		"by_method": [
			{"label": "card", "count": 60, "amount": 90000.00},
			{"label": "sbp", "count": 20, "amount": 30000.00}
		],
		"period": {
			"from": "2026-03-01",
			"to": "2026-03-12",
			"timezone": "Europe/Moscow"
		},
		"shop": {
			"id": 1,
			"name": "Test"
		}
	}`

	var breakdown StatisticsBreakdown
	if err := json.Unmarshal([]byte(data), &breakdown); err != nil {
		t.Fatalf("failed to unmarshal: %v", err)
	}

	if len(breakdown.ByStatus) != 1 {
		t.Errorf("expected 1 by_status item, got %d", len(breakdown.ByStatus))
	}
	if len(breakdown.ByMethod) != 2 {
		t.Errorf("expected 2 by_method items, got %d", len(breakdown.ByMethod))
	}
	if breakdown.ByMethod[0].Label != "card" {
		t.Errorf("expected 'card', got %q", breakdown.ByMethod[0].Label)
	}
}
