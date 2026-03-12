import type { HttpClient } from '../http-client.js';
import type {
  Notification,
  NotificationFilters,
  CursorPaginationMeta,
  PagePaginationMeta,
} from '../models/index.js';

/** Response shape for notifications list endpoint. */
export interface NotificationListResponse {
  success: boolean;
  data: {
    items: Notification[];
    meta?: CursorPaginationMeta | PagePaginationMeta;
  };
}

/** Response shape for mark-as-read endpoint. */
export interface MarkAsReadResponse {
  success: boolean;
  message?: string;
}

/**
 * API methods for notifications.
 */
export class NotificationsApi {
  constructor(private readonly httpClient: HttpClient) {}

  /** List notifications with optional filters and pagination. */
  async list(filters?: NotificationFilters): Promise<NotificationListResponse> {
    return this.httpClient.get<NotificationListResponse>(
      '/notifications',
      filters as Record<string, unknown> | undefined,
    );
  }

  /** Mark a notification as read. */
  async markAsRead(id: string): Promise<MarkAsReadResponse> {
    return this.httpClient.put<MarkAsReadResponse>(
      `/notifications/${id}/read`,
    );
  }
}
