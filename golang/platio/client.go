package platio

// Client is the main entry point for the Platio SDK.
// It provides access to all API services.
type Client struct {
	// Shops provides access to shop-related API endpoints.
	Shops *ShopsService

	// Balances provides access to balance-related API endpoints.
	Balances *BalancesService

	// Payments provides access to payment-related API endpoints.
	Payments *PaymentsService

	// Payouts provides access to payout-related API endpoints.
	Payouts *PayoutsService

	// Statistics provides access to statistics-related API endpoints.
	Statistics *StatisticsService

	// Notifications provides access to notification-related API endpoints.
	Notifications *NotificationsService

	http *httpClient
}

// NewClient creates a new Platio API client with the given token and options.
//
// Usage:
//
//	client := platio.NewClient("your-api-token",
//	    platio.WithBaseURL("https://platio.by/api/v3"),
//	    platio.WithTimeout(30 * time.Second),
//	)
func NewClient(token string, opts ...Option) *Client {
	cfg := &config{
		baseURL: DefaultBaseURL,
		token:   token,
		timeout: DefaultTimeout,
	}

	for _, opt := range opts {
		opt(cfg)
	}

	hc := newHTTPClient(cfg)

	c := &Client{
		http: hc,
	}

	c.Shops = &ShopsService{client: hc}
	c.Balances = &BalancesService{client: hc}
	c.Payments = &PaymentsService{client: hc}
	c.Payouts = &PayoutsService{client: hc}
	c.Statistics = &StatisticsService{client: hc}
	c.Notifications = &NotificationsService{client: hc}

	return c
}
