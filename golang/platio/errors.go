package platio

import (
	"errors"
	"fmt"
)

// ApiError represents an error returned by the Platio API.
type ApiError struct {
	// StatusCode is the HTTP status code of the response.
	StatusCode int `json:"status_code"`
	// Message is the error message from the API.
	Message string `json:"message"`
	// ValidationErrors contains per-field validation errors (HTTP 422).
	ValidationErrors map[string][]string `json:"errors,omitempty"`
}

// Error implements the error interface.
func (e *ApiError) Error() string {
	if len(e.ValidationErrors) > 0 {
		return fmt.Sprintf("platio API error %d: %s (validation errors: %v)", e.StatusCode, e.Message, e.ValidationErrors)
	}
	return fmt.Sprintf("platio API error %d: %s", e.StatusCode, e.Message)
}

// IsApiError checks whether the given error is an *ApiError.
func IsApiError(err error) bool {
	var apiErr *ApiError
	return errors.As(err, &apiErr)
}

// IsAuthError checks whether the given error is a 401 Unauthorized API error.
func IsAuthError(err error) bool {
	var apiErr *ApiError
	if errors.As(err, &apiErr) {
		return apiErr.StatusCode == 401
	}
	return false
}

// IsValidationError checks whether the given error is a 422 Validation API error.
func IsValidationError(err error) bool {
	var apiErr *ApiError
	if errors.As(err, &apiErr) {
		return apiErr.StatusCode == 422
	}
	return false
}

// IsNotFoundError checks whether the given error is a 404 Not Found API error.
func IsNotFoundError(err error) bool {
	var apiErr *ApiError
	if errors.As(err, &apiErr) {
		return apiErr.StatusCode == 404
	}
	return false
}

// GetApiError extracts the *ApiError from an error chain.
// Returns nil if the error is not an API error.
func GetApiError(err error) *ApiError {
	var apiErr *ApiError
	if errors.As(err, &apiErr) {
		return apiErr
	}
	return nil
}
