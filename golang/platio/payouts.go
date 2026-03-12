package platio

import (
	"context"
	"encoding/json"
	"fmt"
)

// PayoutsService handles payout-related API endpoints.
type PayoutsService struct {
	client *httpClient
}

// PayoutListResult holds the result of listing payouts including pagination meta.
type PayoutListResult struct {
	Data []Payout        `json:"data"`
	Meta json.RawMessage `json:"meta,omitempty"`
}

// List returns a list of payouts matching the given filters.
func (s *PayoutsService) List(ctx context.Context, filters *PayoutFilters) (*PayoutListResult, error) {
	query := structToURLValues(filters)
	var resp struct {
		Success bool            `json:"success"`
		Data    []Payout        `json:"data"`
		Meta    json.RawMessage `json:"meta,omitempty"`
	}
	if err := s.client.get(ctx, "/payouts", query, &resp); err != nil {
		return nil, err
	}
	return &PayoutListResult{
		Data: resp.Data,
		Meta: resp.Meta,
	}, nil
}

// Create creates a new payout and returns the payout ID.
func (s *PayoutsService) Create(ctx context.Context, req CreatePayoutRequest) (*CreatePayoutResponse, error) {
	var resp ApiResponse[CreatePayoutResponse]
	if err := s.client.post(ctx, "/payouts", req, &resp); err != nil {
		return nil, err
	}
	return &resp.Data, nil
}

// Get returns detailed information about a specific payout.
func (s *PayoutsService) Get(ctx context.Context, id int) (*PayoutDetail, error) {
	path := fmt.Sprintf("/payouts/%d", id)
	var resp ApiResponse[PayoutDetail]
	if err := s.client.get(ctx, path, nil, &resp); err != nil {
		return nil, err
	}
	return &resp.Data, nil
}
