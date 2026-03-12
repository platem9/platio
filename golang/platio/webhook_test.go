package platio

import (
	"bytes"
	"net/http"
	"strings"
	"testing"
)

func TestParseWebhookSuccess(t *testing.T) {
	body := `{"id":123,"amount":"1500.00","currency":"rub","uuid":"order-123","payment_status":"success"}`
	payload, err := ParseWebhook(strings.NewReader(body))
	if err != nil {
		t.Fatalf("unexpected error: %v", err)
	}

	if payload.ID != 123 {
		t.Errorf("expected ID 123, got %d", payload.ID)
	}
	if payload.Amount != "1500.00" {
		t.Errorf("expected amount '1500.00', got %q", payload.Amount)
	}
	if payload.Currency != "rub" {
		t.Errorf("expected currency 'rub', got %q", payload.Currency)
	}
	if payload.UUID != "order-123" {
		t.Errorf("expected uuid 'order-123', got %q", payload.UUID)
	}
	if payload.PaymentStatus != "success" {
		t.Errorf("expected payment_status 'success', got %q", payload.PaymentStatus)
	}
	if !payload.IsSuccess() {
		t.Error("expected IsSuccess() to return true")
	}
	if payload.IsCanceled() {
		t.Error("expected IsCanceled() to return false")
	}
}

func TestParseWebhookCancel(t *testing.T) {
	body := `{"id":456,"amount":"2000.00","currency":"rub","uuid":"order-456","payment_status":"cancel"}`
	payload, err := ParseWebhook(strings.NewReader(body))
	if err != nil {
		t.Fatalf("unexpected error: %v", err)
	}

	if payload.ID != 456 {
		t.Errorf("expected ID 456, got %d", payload.ID)
	}
	if !payload.IsCanceled() {
		t.Error("expected IsCanceled() to return true")
	}
	if payload.IsSuccess() {
		t.Error("expected IsSuccess() to return false")
	}
}

func TestParseWebhookInvalidJSON(t *testing.T) {
	body := `{invalid json}`
	_, err := ParseWebhook(strings.NewReader(body))
	if err == nil {
		t.Error("expected error for invalid JSON, got nil")
	}
}

func TestParseWebhookEmptyBody(t *testing.T) {
	body := ``
	_, err := ParseWebhook(strings.NewReader(body))
	if err == nil {
		t.Error("expected error for empty body, got nil")
	}
}

func TestParseWebhookRequest(t *testing.T) {
	body := `{"id":789,"amount":"3000.00","currency":"rub","uuid":"order-789","payment_status":"success"}`
	req, err := http.NewRequest(http.MethodPost, "/webhook", bytes.NewBufferString(body))
	if err != nil {
		t.Fatalf("failed to create request: %v", err)
	}
	req.Header.Set("Content-Type", "application/json")

	payload, err := ParseWebhookRequest(req)
	if err != nil {
		t.Fatalf("unexpected error: %v", err)
	}

	if payload.ID != 789 {
		t.Errorf("expected ID 789, got %d", payload.ID)
	}
	if payload.Amount != "3000.00" {
		t.Errorf("expected amount '3000.00', got %q", payload.Amount)
	}
	if !payload.IsSuccess() {
		t.Error("expected IsSuccess() to return true")
	}
}

func TestParseWebhookRequestNilBody(t *testing.T) {
	req, _ := http.NewRequest(http.MethodPost, "/webhook", nil)
	_, err := ParseWebhookRequest(req)
	if err == nil {
		t.Error("expected error for nil body, got nil")
	}
}
