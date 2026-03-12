package platio

import (
	"context"
	"encoding/json"
	"net/http"
	"net/http/httptest"
	"testing"
	"time"
)

func TestNewClientDefaults(t *testing.T) {
	client := NewClient("test-token")

	if client.Shops == nil {
		t.Error("Shops service should not be nil")
	}
	if client.Balances == nil {
		t.Error("Balances service should not be nil")
	}
	if client.Payments == nil {
		t.Error("Payments service should not be nil")
	}
	if client.Payouts == nil {
		t.Error("Payouts service should not be nil")
	}
	if client.Statistics == nil {
		t.Error("Statistics service should not be nil")
	}
	if client.Notifications == nil {
		t.Error("Notifications service should not be nil")
	}

	if client.http.baseURL != DefaultBaseURL {
		t.Errorf("expected baseURL %s, got %s", DefaultBaseURL, client.http.baseURL)
	}
	if client.http.token != "test-token" {
		t.Errorf("expected token 'test-token', got %s", client.http.token)
	}
}

func TestNewClientWithOptions(t *testing.T) {
	client := NewClient("my-token",
		WithBaseURL("https://custom.api.com/v3"),
		WithTimeout(10*time.Second),
	)

	if client.http.baseURL != "https://custom.api.com/v3" {
		t.Errorf("expected custom baseURL, got %s", client.http.baseURL)
	}
}

func TestNewClientWithHTTPClient(t *testing.T) {
	custom := &http.Client{Timeout: 5 * time.Second}
	client := NewClient("token", WithHTTPClient(custom))

	if client.http.client != custom {
		t.Error("expected custom HTTP client to be used")
	}
}

func TestAuthorizationHeader(t *testing.T) {
	server := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		auth := r.Header.Get("Authorization")
		if auth != "Bearer test-token-123" {
			t.Errorf("expected Authorization 'Bearer test-token-123', got %q", auth)
		}

		accept := r.Header.Get("Accept")
		if accept != "application/json" {
			t.Errorf("expected Accept 'application/json', got %q", accept)
		}

		w.Header().Set("Content-Type", "application/json")
		json.NewEncoder(w).Encode(map[string]interface{}{
			"success": true,
			"data":    []interface{}{},
		})
	}))
	defer server.Close()

	client := NewClient("test-token-123", WithBaseURL(server.URL))
	_, err := client.Shops.List(context.Background())
	if err != nil {
		t.Fatalf("unexpected error: %v", err)
	}
}

func TestApiErrorHandling(t *testing.T) {
	server := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		w.Header().Set("Content-Type", "application/json")
		w.WriteHeader(http.StatusUnauthorized)
		json.NewEncoder(w).Encode(map[string]interface{}{
			"success": false,
			"message": "Unauthenticated",
		})
	}))
	defer server.Close()

	client := NewClient("bad-token", WithBaseURL(server.URL))
	_, err := client.Shops.List(context.Background())

	if err == nil {
		t.Fatal("expected error, got nil")
	}

	if !IsApiError(err) {
		t.Error("expected IsApiError to return true")
	}
	if !IsAuthError(err) {
		t.Error("expected IsAuthError to return true")
	}
	if IsNotFoundError(err) {
		t.Error("expected IsNotFoundError to return false")
	}

	apiErr := GetApiError(err)
	if apiErr == nil {
		t.Fatal("expected GetApiError to return non-nil")
	}
	if apiErr.StatusCode != 401 {
		t.Errorf("expected status 401, got %d", apiErr.StatusCode)
	}
	if apiErr.Message != "Unauthenticated" {
		t.Errorf("expected message 'Unauthenticated', got %q", apiErr.Message)
	}
}

func TestValidationErrorHandling(t *testing.T) {
	server := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		w.Header().Set("Content-Type", "application/json")
		w.WriteHeader(http.StatusUnprocessableEntity)
		json.NewEncoder(w).Encode(map[string]interface{}{
			"success": false,
			"message": "Ошибка валидации",
			"errors": map[string][]string{
				"amount": {"Поле amount обязательно"},
			},
		})
	}))
	defer server.Close()

	client := NewClient("token", WithBaseURL(server.URL))
	_, err := client.Payments.Create(context.Background(), CreatePaymentRequest{})

	if err == nil {
		t.Fatal("expected error, got nil")
	}
	if !IsValidationError(err) {
		t.Error("expected IsValidationError to return true")
	}

	apiErr := GetApiError(err)
	if apiErr == nil {
		t.Fatal("expected GetApiError to return non-nil")
	}
	if len(apiErr.ValidationErrors) == 0 {
		t.Error("expected validation errors to be present")
	}
	if _, ok := apiErr.ValidationErrors["amount"]; !ok {
		t.Error("expected 'amount' field in validation errors")
	}
}

func TestNotFoundErrorHandling(t *testing.T) {
	server := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		w.Header().Set("Content-Type", "application/json")
		w.WriteHeader(http.StatusNotFound)
		json.NewEncoder(w).Encode(map[string]interface{}{
			"success": false,
			"message": "Платёж не найден",
		})
	}))
	defer server.Close()

	client := NewClient("token", WithBaseURL(server.URL))
	_, err := client.Payments.Get(context.Background(), 999)

	if err == nil {
		t.Fatal("expected error, got nil")
	}
	if !IsNotFoundError(err) {
		t.Error("expected IsNotFoundError to return true")
	}
}

func TestShopsList(t *testing.T) {
	server := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		if r.Method != http.MethodGet {
			t.Errorf("expected GET, got %s", r.Method)
		}
		if r.URL.Path != "/shops" {
			t.Errorf("expected /shops, got %s", r.URL.Path)
		}

		w.Header().Set("Content-Type", "application/json")
		json.NewEncoder(w).Encode(map[string]interface{}{
			"success": true,
			"data": []map[string]interface{}{
				{
					"id":             1,
					"title":          "Test Shop",
					"url":            "https://shop.test",
					"status":         1,
					"status_text":    "Работает",
					"allow_payments": true,
					"allow_payouts":  false,
				},
			},
		})
	}))
	defer server.Close()

	client := NewClient("token", WithBaseURL(server.URL))
	shops, err := client.Shops.List(context.Background())
	if err != nil {
		t.Fatalf("unexpected error: %v", err)
	}
	if len(shops) != 1 {
		t.Fatalf("expected 1 shop, got %d", len(shops))
	}
	if shops[0].Title != "Test Shop" {
		t.Errorf("expected 'Test Shop', got %q", shops[0].Title)
	}
	if !shops[0].AllowPayments {
		t.Error("expected AllowPayments to be true")
	}
}

func TestPaymentsList(t *testing.T) {
	server := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		if r.URL.Query().Get("shop_id") != "1" {
			t.Errorf("expected shop_id=1, got %q", r.URL.Query().Get("shop_id"))
		}
		if r.URL.Query().Get("status") != "3" {
			t.Errorf("expected status=3, got %q", r.URL.Query().Get("status"))
		}

		w.Header().Set("Content-Type", "application/json")
		json.NewEncoder(w).Encode(map[string]interface{}{
			"success": true,
			"data":    []interface{}{},
			"meta": map[string]interface{}{
				"per_page":    20,
				"next_cursor": nil,
				"prev_cursor": nil,
				"has_more":    false,
			},
		})
	}))
	defer server.Close()

	client := NewClient("token", WithBaseURL(server.URL))
	shopID := 1
	status := 3
	result, err := client.Payments.List(context.Background(), &PaymentFilters{
		ShopID: &shopID,
		Status: &status,
	})
	if err != nil {
		t.Fatalf("unexpected error: %v", err)
	}
	if result == nil {
		t.Fatal("expected result, got nil")
	}
}
