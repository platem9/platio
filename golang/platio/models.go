package platio

import "encoding/json"

// ===== Response wrappers =====

// ApiResponse wraps a single-object API response.
type ApiResponse[T any] struct {
	Success bool   `json:"success"`
	Message string `json:"message,omitempty"`
	Data    T      `json:"data"`
}

// PaginatedResponse wraps a paginated API response with cursor or page meta.
type PaginatedResponse[T any] struct {
	Success bool            `json:"success"`
	Data    []T             `json:"data"`
	Meta    json.RawMessage `json:"meta,omitempty"`
}

// ===== Pagination =====

// CursorPaginationMeta represents cursor-based pagination metadata.
type CursorPaginationMeta struct {
	PerPage    int     `json:"per_page"`
	NextCursor *string `json:"next_cursor"`
	PrevCursor *string `json:"prev_cursor"`
	HasMore    bool    `json:"has_more"`
}

// PagePaginationMeta represents page-based pagination metadata.
type PagePaginationMeta struct {
	CurrentPage int `json:"current_page"`
	LastPage    int `json:"last_page"`
	PerPage     int `json:"per_page"`
	Total       int `json:"total"`
}

// ===== Shop =====

// Shop represents a merchant shop.
type Shop struct {
	ID            int    `json:"id"`
	Title         string `json:"title"`
	URL           string `json:"url"`
	Status        int    `json:"status"`
	StatusText    string `json:"status_text"`
	AllowPayments bool   `json:"allow_payments"`
	AllowPayouts  bool   `json:"allow_payouts"`
}

// ===== Balance =====

// Balance represents a shop balance.
type Balance struct {
	ShopID    int    `json:"shop_id"`
	Currency  string `json:"currency"`
	Type      string `json:"type"`
	Balance   string `json:"balance"`
	Hold      string `json:"hold"`
	Available string `json:"available"`
}

// ===== Payment =====

// Payment represents a payment in list responses.
type Payment struct {
	ID            int     `json:"id"`
	ShopID        int     `json:"shop_id"`
	ShopTitle     string  `json:"shop_title"`
	UUID          string  `json:"uuid"`
	ExternalID    string  `json:"external_id"`
	Client        string  `json:"client"`
	Amount        string  `json:"amount"`
	Currency      string  `json:"currency"`
	Status        int     `json:"status"`
	StatusText    string  `json:"status_text"`
	PaymentMethod *string `json:"payment_method"`
	Description   string  `json:"description"`
	CreatedAt     string  `json:"created_at"`
	PaidDate      *string `json:"paid_date"`
}

// PaymentDetail represents detailed payment information.
type PaymentDetail struct {
	ID                 int           `json:"id"`
	ShopID             int           `json:"shop_id"`
	ShopTitle          string        `json:"shop_title"`
	UUID               string        `json:"uuid"`
	ExternalID         string        `json:"external_id"`
	Client             string        `json:"client"`
	Amount             string        `json:"amount"`
	Currency           string        `json:"currency"`
	Status             int           `json:"status"`
	StatusText         string        `json:"status_text"`
	PaymentMethod      *string       `json:"payment_method"`
	Description        string        `json:"description"`
	CreatedAt          string        `json:"created_at"`
	PaidDate           *string       `json:"paid_date"`
	Commission         *string       `json:"commission"`
	CardBrand          *string       `json:"card_brand"`
	CardNumber         *string       `json:"card_number"`
	WebsiteURL         *string       `json:"website_url"`
	HoldTime           *int          `json:"hold_time"`
	Language           string        `json:"language"`
	RepresentationType *int          `json:"representation_type"`
	Items              []PaymentItem `json:"items"`
	Receipts           []Receipt     `json:"receipts"`
}

// PaymentItem represents a line item within a payment.
type PaymentItem struct {
	ID             int     `json:"id"`
	Description    string  `json:"description"`
	Quantity       float64 `json:"quantity"`
	Price          float64 `json:"price"`
	VatCode        int     `json:"vat_code"`
	PaymentSubject int     `json:"payment_subject"`
	PaymentMode    int     `json:"payment_mode"`
}

// Receipt represents a fiscal receipt.
type Receipt struct {
	ID        int    `json:"id"`
	Type      string `json:"type"`
	Status    string `json:"status"`
	CreatedAt string `json:"created_at"`
}

// ===== Payout =====

// Payout represents a payout in list responses.
type Payout struct {
	ID             int    `json:"id"`
	ShopID         int    `json:"shop_id"`
	ShopTitle      string `json:"shop_title"`
	Amount         string `json:"amount"`
	Currency       string `json:"currency"`
	Status         int    `json:"status"`
	StatusText     string `json:"status_text"`
	Recipient      string `json:"recipient"`
	PaymentAccount string `json:"payment_account"`
	BankName       string `json:"bank_name"`
	CreatedAt      string `json:"created_at"`
}

// PayoutDetail represents detailed payout information.
type PayoutDetail struct {
	ID             int     `json:"id"`
	ShopID         int     `json:"shop_id"`
	ShopTitle      string  `json:"shop_title"`
	Amount         string  `json:"amount"`
	Currency       string  `json:"currency"`
	Status         int     `json:"status"`
	StatusText     string  `json:"status_text"`
	Recipient      string  `json:"recipient"`
	PaymentAccount string  `json:"payment_account"`
	BankName       string  `json:"bank_name"`
	CreatedAt      string  `json:"created_at"`
	BIC            string  `json:"bic"`
	INN            string  `json:"inn"`
	PaymentPurpose string  `json:"payment_purpose"`
	Commission     *string `json:"commission"`
	PaidDate       *string `json:"paid_date"`
}

// ===== Notification =====

// Notification represents a user notification.
type Notification struct {
	ID        string  `json:"id"`
	UserText  string  `json:"user_text"`
	ReadAt    *string `json:"read_at"`
	CreatedAt string  `json:"created_at"`
}

// NotificationListData represents the notification list response structure.
type NotificationListData struct {
	Items []Notification  `json:"items"`
	Meta  json.RawMessage `json:"meta,omitempty"`
}

// ===== Statistics =====

// Statistics represents the full statistics response.
type Statistics struct {
	KPI                   *StatisticsKPI      `json:"kpi"`
	DailyStats            []DailyStat         `json:"daily_stats"`
	Withdrawals           []Withdrawal        `json:"withdrawals"`
	WithdrawalsPagination *PagePaginationMeta `json:"withdrawals_pagination"`
	Period                *StatisticsPeriod   `json:"period"`
	Shop                  *StatisticsShop     `json:"shop"`
}

// StatisticsKPI represents key performance indicators.
type StatisticsKPI struct {
	Turnover               float64 `json:"turnover"`
	Income                 float64 `json:"income"`
	AverageCheck           float64 `json:"average_check"`
	PaymentsTotal          int     `json:"payments_total"`
	PaymentsCreated        int     `json:"payments_created"`
	RefundsTotal           float64 `json:"refunds_total"`
	RefundsCount           int     `json:"refunds_count"`
	RefundsRate            float64 `json:"refunds_rate"`
	ConversionRate         float64 `json:"conversion_rate"`
	Balance                float64 `json:"balance"`
	BalanceAvailableSimple float64 `json:"balance_available_simple"`
	AvailableForWithdrawal float64 `json:"available_for_withdrawal"`
	TurnoverChange         float64 `json:"turnover_change"`
	IncomeChange           float64 `json:"income_change"`
	AverageCheckChange     float64 `json:"average_check_change"`
	PaymentsTotalChange    float64 `json:"payments_total_change"`
	RefundsTotalChange     float64 `json:"refunds_total_change"`
}

// DailyStat represents a single day/period in the statistics chart data.
type DailyStat struct {
	Date             string  `json:"date"`
	CreatedCount     int     `json:"created_count"`
	ProcessedCount   int     `json:"processed_count"`
	TotalAmount      float64 `json:"total_amount"`
	CommissionAmount float64 `json:"commission_amount"`
	NetAmount        float64 `json:"net_amount"`
	CommissionRate   float64 `json:"commission_rate"`
	RefundsAmount    float64 `json:"refunds_amount"`
	ErrorAmount      float64 `json:"error_amount"`
}

// Withdrawal represents a single withdrawal in statistics.
type Withdrawal struct {
	ID              int     `json:"id"`
	Date            string  `json:"date"`
	Amount          float64 `json:"amount"`
	Currency        string  `json:"currency"`
	Type            int     `json:"type"`
	TypeText        string  `json:"type_text"`
	Status          int     `json:"status"`
	StatusText      string  `json:"status_text"`
	BalanceType     int     `json:"balance_type"`
	BalanceTypeText string  `json:"balance_type_text"`
	Description     *string `json:"description"`
}

// StatisticsPeriod represents the period information in statistics.
type StatisticsPeriod struct {
	From     string `json:"from"`
	To       string `json:"to"`
	Timezone string `json:"timezone"`
}

// StatisticsShop represents the shop info in statistics.
type StatisticsShop struct {
	ID   int    `json:"id"`
	Name string `json:"name"`
}

// ===== Statistics Breakdown =====

// StatisticsBreakdown represents the breakdown statistics response.
type StatisticsBreakdown struct {
	ByStatus []BreakdownItem   `json:"by_status"`
	ByMethod []BreakdownItem   `json:"by_method"`
	Period   *StatisticsPeriod `json:"period"`
	Shop     *StatisticsShop   `json:"shop"`
}

// BreakdownItem represents a single item in the breakdown.
type BreakdownItem struct {
	Label  string  `json:"label"`
	Count  int     `json:"count"`
	Amount float64 `json:"amount"`
}

// ===== Webhook =====

// WebhookPayload represents the incoming webhook notification body.
type WebhookPayload struct {
	ID            int    `json:"id"`
	Amount        string `json:"amount"`
	Currency      string `json:"currency"`
	UUID          string `json:"uuid"`
	PaymentStatus string `json:"payment_status"`
}

// IsSuccess returns true if the payment was successful.
func (w *WebhookPayload) IsSuccess() bool {
	return w.PaymentStatus == "success"
}

// IsCanceled returns true if the payment was canceled.
func (w *WebhookPayload) IsCanceled() bool {
	return w.PaymentStatus == "cancel"
}

// ===== Request structs =====

// CreatePaymentRequest represents the request body for creating a payment.
type CreatePaymentRequest struct {
	ShopID             int                 `json:"shop_id"`
	Amount             float64             `json:"amount"`
	Currency           string              `json:"currency"`
	Description        string              `json:"description"`
	Client             string              `json:"client,omitempty"`
	ExternalID         string              `json:"external_id,omitempty"`
	WebsiteURL         string              `json:"website_url,omitempty"`
	HoldTime           *int                `json:"hold_time,omitempty"`
	Language           string              `json:"language,omitempty"`
	RepresentationType int                 `json:"representation_type,omitempty"`
	ExpiresAt          string              `json:"expires_at,omitempty"`
	Items              []CreatePaymentItem `json:"items,omitempty"`
}

// CreatePaymentItem represents a line item in a payment creation request.
type CreatePaymentItem struct {
	Description     string  `json:"description"`
	Quantity        float64 `json:"quantity"`
	Price           float64 `json:"price"`
	VatCode         int     `json:"vat_code"`
	PaymentSubject  int     `json:"payment_subject"`
	PaymentMode     int     `json:"payment_mode"`
	MeasurementUnit *int    `json:"measurement_unit,omitempty"`
}

// CreatePaymentResponse represents the response from payment creation.
type CreatePaymentResponse struct {
	ID         int    `json:"id"`
	PaymentURL string `json:"payment_url"`
}

// CreatePayoutRequest represents the request body for creating a payout.
type CreatePayoutRequest struct {
	ShopID         int     `json:"shop_id"`
	Amount         float64 `json:"amount"`
	Currency       string  `json:"currency"`
	BIC            string  `json:"bic"`
	INN            string  `json:"inn"`
	BankName       string  `json:"bank_name"`
	Recipient      string  `json:"recipient"`
	PaymentAccount string  `json:"payment_account"`
}

// CreatePayoutResponse represents the response from payout creation.
type CreatePayoutResponse struct {
	ID int `json:"id"`
}

// CallbackEvents represents callback event settings for payments.
type CallbackEvents struct {
	PaymentCanceled  *bool `json:"payment_canceled,omitempty"`
	PaymentSucceeded *bool `json:"payment_succeeded,omitempty"`
	RefundCanceled   *bool `json:"refund_canceled,omitempty"`
	RefundSucceeded  *bool `json:"refund_succeeded,omitempty"`
}

// UpdatePaymentSettingsRequest represents the request body for updating payment settings.
type UpdatePaymentSettingsRequest struct {
	CallbackPaymentURL string          `json:"callback_payment_url,omitempty"`
	CallbackEvents     *CallbackEvents `json:"callback_events,omitempty"`
}

// PayoutCallbackEvents represents callback event settings for payouts.
type PayoutCallbackEvents struct {
	PayoutCanceled  *bool `json:"payout_canceled,omitempty"`
	PayoutSucceeded *bool `json:"payout_succeeded,omitempty"`
	PayoutPending   *bool `json:"payout_pending,omitempty"`
	PayoutFailed    *bool `json:"payout_failed,omitempty"`
}

// UpdatePayoutSettingsRequest represents the request body for updating payout settings.
type UpdatePayoutSettingsRequest struct {
	CallbackPayoutURL string                `json:"callback_payout_url,omitempty"`
	CallbackEvents    *PayoutCallbackEvents `json:"callback_events,omitempty"`
}

// SuccessResponse represents a generic success response.
type SuccessResponse struct {
	Success bool   `json:"success"`
	Message string `json:"message,omitempty"`
}

// ReceiptsData represents the receipt list data wrapper.
type ReceiptsData struct {
	Items []Receipt `json:"items"`
}

// ===== Filter / Params structs =====

// PaymentFilters represents query parameters for listing payments.
type PaymentFilters struct {
	ShopID         *int     `url:"shop_id,omitempty"`
	Status         *int     `url:"status,omitempty"`
	DateFrom       string   `url:"date_from,omitempty"`
	DateTo         string   `url:"date_to,omitempty"`
	Search         string   `url:"search,omitempty"`
	PaymentMethod  string   `url:"payment_method,omitempty"`
	AmountFrom     *float64 `url:"amount_from,omitempty"`
	AmountTo       *float64 `url:"amount_to,omitempty"`
	PerPage        *int     `url:"per_page,omitempty"`
	PaginationType string   `url:"pagination_type,omitempty"`
	Page           *int     `url:"page,omitempty"`
	Cursor         string   `url:"cursor,omitempty"`
}

// PayoutFilters represents query parameters for listing payouts.
type PayoutFilters struct {
	ShopID         *int   `url:"shop_id,omitempty"`
	Status         *int   `url:"status,omitempty"`
	DateFrom       string `url:"date_from,omitempty"`
	DateTo         string `url:"date_to,omitempty"`
	Search         string `url:"search,omitempty"`
	PerPage        *int   `url:"per_page,omitempty"`
	PaginationType string `url:"pagination_type,omitempty"`
	Page           *int   `url:"page,omitempty"`
	Cursor         string `url:"cursor,omitempty"`
}

// NotificationFilters represents query parameters for listing notifications.
type NotificationFilters struct {
	UnreadOnly     *bool  `url:"unread_only,omitempty"`
	PerPage        *int   `url:"per_page,omitempty"`
	PaginationType string `url:"pagination_type,omitempty"`
	Cursor         string `url:"cursor,omitempty"`
	Page           *int   `url:"page,omitempty"`
}

// StatisticsParams represents query parameters for statistics.
type StatisticsParams struct {
	ShopID             int    `url:"shop_id"`
	DateFrom           string `url:"date_from"`
	DateTo             string `url:"date_to"`
	TimeFrom           string `url:"time_from,omitempty"`
	TimeTo             string `url:"time_to,omitempty"`
	Timezone           string `url:"timezone,omitempty"`
	GroupBy            string `url:"group_by,omitempty"`
	WithdrawalsPage    *int   `url:"withdrawals_page,omitempty"`
	WithdrawalsPerPage *int   `url:"withdrawals_per_page,omitempty"`
}

// BreakdownParams represents query parameters for statistics breakdown.
type BreakdownParams struct {
	ShopID   int    `url:"shop_id"`
	DateFrom string `url:"date_from"`
	DateTo   string `url:"date_to"`
	Timezone string `url:"timezone,omitempty"`
}
