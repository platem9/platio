package platio

import (
	"context"
	"encoding/json"
	"fmt"
)

// NotificationsService handles notification-related API endpoints.
type NotificationsService struct {
	client *httpClient
}

// NotificationListResult holds the result of listing notifications including pagination meta.
type NotificationListResult struct {
	Items []Notification  `json:"items"`
	Meta  json.RawMessage `json:"meta,omitempty"`
}

// List returns a list of notifications matching the given filters.
func (s *NotificationsService) List(ctx context.Context, filters *NotificationFilters) (*NotificationListResult, error) {
	query := structToURLValues(filters)
	var resp struct {
		Success bool `json:"success"`
		Data    struct {
			Items []Notification  `json:"items"`
			Meta  json.RawMessage `json:"meta,omitempty"`
		} `json:"data"`
	}
	if err := s.client.get(ctx, "/notifications", query, &resp); err != nil {
		return nil, err
	}
	return &NotificationListResult{
		Items: resp.Data.Items,
		Meta:  resp.Data.Meta,
	}, nil
}

// MarkAsRead marks a notification as read.
func (s *NotificationsService) MarkAsRead(ctx context.Context, id string) error {
	path := fmt.Sprintf("/notifications/%s/read", id)
	var resp SuccessResponse
	return s.client.put(ctx, path, nil, &resp)
}
