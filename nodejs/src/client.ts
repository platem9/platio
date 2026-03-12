import type { PlatioConfig } from './config.js';
import { HttpClient } from './http-client.js';
import { ShopsApi } from './api/shops.js';
import { BalancesApi } from './api/balances.js';
import { PaymentsApi } from './api/payments.js';
import { PayoutsApi } from './api/payouts.js';
import { StatisticsApi } from './api/statistics.js';
import { NotificationsApi } from './api/notifications.js';

/**
 * Main Platio SDK client — facade providing access to all API resources.
 *
 * @example
 * ```ts
 * const client = new PlatioClient({ token: 'your-token' });
 * const shops = await client.shops.list();
 * ```
 */
export class PlatioClient {
  readonly shops: ShopsApi;
  readonly balances: BalancesApi;
  readonly payments: PaymentsApi;
  readonly payouts: PayoutsApi;
  readonly statistics: StatisticsApi;
  readonly notifications: NotificationsApi;

  constructor(config: PlatioConfig) {
    const httpClient = new HttpClient(config);

    this.shops = new ShopsApi(httpClient);
    this.balances = new BalancesApi(httpClient);
    this.payments = new PaymentsApi(httpClient);
    this.payouts = new PayoutsApi(httpClient);
    this.statistics = new StatisticsApi(httpClient);
    this.notifications = new NotificationsApi(httpClient);
  }
}
