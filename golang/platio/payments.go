package platio

import (
	"context"
	"encoding/json"
	"fmt"
)

// PaymentsService handles payment-related API endpoints.
type PaymentsService struct {
	client *httpClient
}

// PaymentListResult holds the result of listing payments including pagination meta.
type PaymentListResult struct {
	Data []Payment       `json:"data"`
	Meta json.RawMessage `json:"meta,omitempty"`
}

// List returns a list of payments matching the given filters.
func (s *PaymentsService) List(ctx context.Context, filters *PaymentFilters) (*PaymentListResult, error) {
	query := structToURLValues(filters)
	var resp struct {
		Success bool            `json:"success"`
		Data    []Payment       `json:"data"`
		Meta    json.RawMessage `json:"meta,omitempty"`
	}
	if err := s.client.get(ctx, "/payments", query, &resp); err != nil {
		return nil, err
	}
	return &PaymentListResult{
		Data: resp.Data,
		Meta: resp.Meta,
	}, nil
}

// Create creates a new payment and returns the payment ID and payment URL.
func (s *PaymentsService) Create(ctx context.Context, req CreatePaymentRequest) (*CreatePaymentResponse, error) {
	var resp ApiResponse[CreatePaymentResponse]
	if err := s.client.post(ctx, "/payments", req, &resp); err != nil {
		return nil, err
	}
	return &resp.Data, nil
}

// Get returns detailed information about a specific payment.
func (s *PaymentsService) Get(ctx context.Context, id int) (*PaymentDetail, error) {
	path := fmt.Sprintf("/payments/%d", id)
	var resp ApiResponse[PaymentDetail]
	if err := s.client.get(ctx, path, nil, &resp); err != nil {
		return nil, err
	}
	return &resp.Data, nil
}

// Refund initiates a refund for a payment.
func (s *PaymentsService) Refund(ctx context.Context, id int) error {
	path := fmt.Sprintf("/payments/%d", id)
	var resp SuccessResponse
	return s.client.put(ctx, path, nil, &resp)
}

// GetReceipts returns the list of fiscal receipts for a payment.
func (s *PaymentsService) GetReceipts(ctx context.Context, id int) ([]Receipt, error) {
	path := fmt.Sprintf("/payments/%d/receipt", id)
	var resp ApiResponse[ReceiptsData]
	if err := s.client.get(ctx, path, nil, &resp); err != nil {
		return nil, err
	}
	return resp.Data.Items, nil
}
