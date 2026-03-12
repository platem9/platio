package platio

import (
	"bytes"
	"context"
	"encoding/json"
	"fmt"
	"io"
	"net/http"
	"net/url"
	"reflect"
	"strings"
)

// httpClient wraps the standard http.Client with Platio-specific behavior.
type httpClient struct {
	client  *http.Client
	baseURL string
	token   string
}

// newHTTPClient creates a new httpClient.
func newHTTPClient(cfg *config) *httpClient {
	client := cfg.httpClient
	if client == nil {
		client = &http.Client{
			Timeout: cfg.timeout,
		}
	}
	return &httpClient{
		client:  client,
		baseURL: strings.TrimRight(cfg.baseURL, "/"),
		token:   cfg.token,
	}
}

// get performs an HTTP GET request.
func (h *httpClient) get(ctx context.Context, path string, query url.Values, result interface{}) error {
	reqURL := h.baseURL + path
	if len(query) > 0 {
		reqURL += "?" + query.Encode()
	}

	req, err := http.NewRequestWithContext(ctx, http.MethodGet, reqURL, nil)
	if err != nil {
		return fmt.Errorf("platio: failed to create request: %w", err)
	}

	return h.do(req, result)
}

// post performs an HTTP POST request with a JSON body.
func (h *httpClient) post(ctx context.Context, path string, body interface{}, result interface{}) error {
	reqURL := h.baseURL + path

	var bodyReader io.Reader
	if body != nil {
		data, err := json.Marshal(body)
		if err != nil {
			return fmt.Errorf("platio: failed to marshal request body: %w", err)
		}
		bodyReader = bytes.NewReader(data)
	}

	req, err := http.NewRequestWithContext(ctx, http.MethodPost, reqURL, bodyReader)
	if err != nil {
		return fmt.Errorf("platio: failed to create request: %w", err)
	}

	if body != nil {
		req.Header.Set("Content-Type", "application/json")
	}

	return h.do(req, result)
}

// put performs an HTTP PUT request with an optional JSON body.
func (h *httpClient) put(ctx context.Context, path string, body interface{}, result interface{}) error {
	reqURL := h.baseURL + path

	var bodyReader io.Reader
	if body != nil {
		data, err := json.Marshal(body)
		if err != nil {
			return fmt.Errorf("platio: failed to marshal request body: %w", err)
		}
		bodyReader = bytes.NewReader(data)
	}

	req, err := http.NewRequestWithContext(ctx, http.MethodPut, reqURL, bodyReader)
	if err != nil {
		return fmt.Errorf("platio: failed to create request: %w", err)
	}

	if body != nil {
		req.Header.Set("Content-Type", "application/json")
	}

	return h.do(req, result)
}

// do executes an HTTP request, handles auth headers and error responses.
func (h *httpClient) do(req *http.Request, result interface{}) error {
	req.Header.Set("Authorization", "Bearer "+h.token)
	req.Header.Set("Accept", "application/json")

	resp, err := h.client.Do(req)
	if err != nil {
		return fmt.Errorf("platio: request failed: %w", err)
	}
	defer resp.Body.Close()

	respBody, err := io.ReadAll(resp.Body)
	if err != nil {
		return fmt.Errorf("platio: failed to read response body: %w", err)
	}

	if resp.StatusCode >= 400 {
		return parseErrorResponse(resp.StatusCode, respBody)
	}

	if result != nil && len(respBody) > 0 {
		if err := json.Unmarshal(respBody, result); err != nil {
			return fmt.Errorf("platio: failed to unmarshal response: %w", err)
		}
	}

	return nil
}

// parseErrorResponse parses an API error from the response body.
func parseErrorResponse(statusCode int, body []byte) error {
	apiErr := &ApiError{
		StatusCode: statusCode,
	}

	// Try to parse as validation error (with "errors" field).
	var validationResp struct {
		Success bool                `json:"success"`
		Message string              `json:"message"`
		Errors  map[string][]string `json:"errors"`
	}
	if err := json.Unmarshal(body, &validationResp); err == nil {
		apiErr.Message = validationResp.Message
		if len(validationResp.Errors) > 0 {
			apiErr.ValidationErrors = validationResp.Errors
		}
		if apiErr.Message == "" {
			apiErr.Message = http.StatusText(statusCode)
		}
		return apiErr
	}

	// Fallback: try simple error response.
	var simpleResp struct {
		Success bool   `json:"success"`
		Message string `json:"message"`
	}
	if err := json.Unmarshal(body, &simpleResp); err == nil && simpleResp.Message != "" {
		apiErr.Message = simpleResp.Message
		return apiErr
	}

	apiErr.Message = http.StatusText(statusCode)
	return apiErr
}

// structToURLValues converts a struct with `url` tags to url.Values.
// Only non-zero/non-empty values are included.
func structToURLValues(s interface{}) url.Values {
	values := url.Values{}
	if s == nil {
		return values
	}

	v := reflect.ValueOf(s)
	if v.Kind() == reflect.Ptr {
		if v.IsNil() {
			return values
		}
		v = v.Elem()
	}
	t := v.Type()

	for i := 0; i < t.NumField(); i++ {
		field := t.Field(i)
		fieldVal := v.Field(i)

		tag := field.Tag.Get("url")
		if tag == "" || tag == "-" {
			continue
		}

		parts := strings.Split(tag, ",")
		key := parts[0]
		omitEmpty := len(parts) > 1 && parts[1] == "omitempty"

		if fieldVal.Kind() == reflect.Ptr {
			if fieldVal.IsNil() {
				continue
			}
			fieldVal = fieldVal.Elem()
		}

		strVal := fmt.Sprintf("%v", fieldVal.Interface())

		if omitEmpty && isZeroValue(fieldVal) {
			continue
		}

		// Special handling for booleans.
		if fieldVal.Kind() == reflect.Bool {
			if fieldVal.Bool() {
				strVal = "1"
			} else if omitEmpty {
				continue
			} else {
				strVal = "0"
			}
		}

		values.Set(key, strVal)
	}

	return values
}

// isZeroValue checks if a reflect.Value is the zero value for its type.
func isZeroValue(v reflect.Value) bool {
	switch v.Kind() {
	case reflect.String:
		return v.String() == ""
	case reflect.Int, reflect.Int8, reflect.Int16, reflect.Int32, reflect.Int64:
		return v.Int() == 0
	case reflect.Uint, reflect.Uint8, reflect.Uint16, reflect.Uint32, reflect.Uint64:
		return v.Uint() == 0
	case reflect.Float32, reflect.Float64:
		return v.Float() == 0
	case reflect.Bool:
		return !v.Bool()
	case reflect.Ptr, reflect.Interface:
		return v.IsNil()
	default:
		return false
	}
}
