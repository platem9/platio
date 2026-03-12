// Client
export { PlatioClient } from './client.js';

// Config
export type { PlatioConfig } from './config.js';
export { DEFAULT_BASE_URL, DEFAULT_TIMEOUT } from './config.js';

// HTTP Client
export { HttpClient } from './http-client.js';

// Errors
export {
  PlatioError,
  ApiError,
  AuthenticationError,
  ValidationError,
  NotFoundError,
} from './errors.js';

// API classes
export { ShopsApi } from './api/shops.js';
export { BalancesApi } from './api/balances.js';
export { PaymentsApi } from './api/payments.js';
export { PayoutsApi } from './api/payouts.js';
export { StatisticsApi } from './api/statistics.js';
export { NotificationsApi } from './api/notifications.js';

// Webhook
export { WebhookHandler } from './webhook.js';

// Models
export type {
  // Shop
  Shop,
  UpdatePaymentSettingsRequest,
  UpdatePayoutSettingsRequest,
  // Balance
  Balance,
  // Payment
  Payment,
  PaymentDetail,
  PaymentItem,
  Receipt,
  CreatePaymentRequest,
  CreatePaymentItem,
  PaymentFilters,
  // Payout
  Payout,
  PayoutDetail,
  CreatePayoutRequest,
  PayoutFilters,
  // Notification
  Notification,
  NotificationFilters,
  // Statistics
  StatisticsKpi,
  DailyStat,
  Withdrawal,
  StatisticsPeriod,
  StatisticsShop,
  Statistics,
  BreakdownItem,
  StatisticsBreakdown,
  StatisticsParams,
  BreakdownParams,
  // Pagination
  CursorPaginationMeta,
  PagePaginationMeta,
  ApiResponse,
  PaginatedResponse,
  // Webhook
  WebhookPayload,
} from './models/index.js';
