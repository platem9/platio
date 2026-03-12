package platio

import (
	"encoding/json"
	"fmt"
	"io"
	"net/http"
)

// ParseWebhook parses a webhook payload from an io.Reader.
func ParseWebhook(body io.Reader) (*WebhookPayload, error) {
	data, err := io.ReadAll(body)
	if err != nil {
		return nil, fmt.Errorf("platio: failed to read webhook body: %w", err)
	}

	var payload WebhookPayload
	if err := json.Unmarshal(data, &payload); err != nil {
		return nil, fmt.Errorf("platio: failed to parse webhook payload: %w", err)
	}

	return &payload, nil
}

// ParseWebhookRequest parses a webhook payload from an *http.Request.
func ParseWebhookRequest(r *http.Request) (*WebhookPayload, error) {
	if r.Body == nil {
		return nil, fmt.Errorf("platio: webhook request body is nil")
	}
	defer r.Body.Close()
	return ParseWebhook(r.Body)
}
