package platio

import (
	"net/http"
	"time"
)

const (
	// DefaultBaseURL is the default Platio API base URL.
	DefaultBaseURL = "https://platio.by/api/v3"

	// DefaultTimeout is the default HTTP client timeout.
	DefaultTimeout = 30 * time.Second
)

// config holds internal client configuration.
type config struct {
	baseURL    string
	token      string
	timeout    time.Duration
	httpClient *http.Client
}

// Option is a functional option for configuring the Client.
type Option func(*config)

// WithBaseURL sets a custom API base URL.
func WithBaseURL(baseURL string) Option {
	return func(c *config) {
		c.baseURL = baseURL
	}
}

// WithTimeout sets a custom HTTP client timeout.
func WithTimeout(timeout time.Duration) Option {
	return func(c *config) {
		c.timeout = timeout
	}
}

// WithHTTPClient sets a custom *http.Client for the SDK to use.
func WithHTTPClient(client *http.Client) Option {
	return func(c *config) {
		c.httpClient = client
	}
}
