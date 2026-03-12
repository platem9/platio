package platio

import (
	"context"
	"fmt"
)

// BalancesService handles balance-related API endpoints.
type BalancesService struct {
	client *httpClient
}

// GetByShop returns balances for a specific shop.
func (s *BalancesService) GetByShop(ctx context.Context, shopID int) ([]Balance, error) {
	path := fmt.Sprintf("/shops/%d/balances", shopID)
	var resp ApiResponse[[]Balance]
	if err := s.client.get(ctx, path, nil, &resp); err != nil {
		return nil, err
	}
	return resp.Data, nil
}
