package platio

import (
	"context"
	"fmt"
)

// ShopsService handles shop-related API endpoints.
type ShopsService struct {
	client *httpClient
}

// List returns all shops of the current user.
func (s *ShopsService) List(ctx context.Context) ([]Shop, error) {
	var resp ApiResponse[[]Shop]
	if err := s.client.get(ctx, "/shops", nil, &resp); err != nil {
		return nil, err
	}
	return resp.Data, nil
}

// UpdatePaymentSettings updates payment notification settings for a shop.
func (s *ShopsService) UpdatePaymentSettings(ctx context.Context, shopID int, req UpdatePaymentSettingsRequest) error {
	path := fmt.Sprintf("/shops/%d/payment-settings", shopID)
	var resp SuccessResponse
	return s.client.put(ctx, path, req, &resp)
}

// UpdatePayoutSettings updates payout notification settings for a shop.
func (s *ShopsService) UpdatePayoutSettings(ctx context.Context, shopID int, req UpdatePayoutSettingsRequest) error {
	path := fmt.Sprintf("/shops/%d/payout-settings", shopID)
	var resp SuccessResponse
	return s.client.put(ctx, path, req, &resp)
}
