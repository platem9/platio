package platio

import "context"

// StatisticsService handles statistics-related API endpoints.
type StatisticsService struct {
	client *httpClient
}

// Get returns aggregated statistics (KPI, chart data, withdrawals) for a shop and period.
func (s *StatisticsService) Get(ctx context.Context, params StatisticsParams) (*Statistics, error) {
	query := structToURLValues(params)
	var resp ApiResponse[Statistics]
	if err := s.client.get(ctx, "/statistics", query, &resp); err != nil {
		return nil, err
	}
	return &resp.Data, nil
}

// Breakdown returns statistics breakdown by status and payment method for a shop and period.
func (s *StatisticsService) Breakdown(ctx context.Context, params BreakdownParams) (*StatisticsBreakdown, error) {
	query := structToURLValues(params)
	var resp ApiResponse[StatisticsBreakdown]
	if err := s.client.get(ctx, "/statistics/breakdown", query, &resp); err != nil {
		return nil, err
	}
	return &resp.Data, nil
}
