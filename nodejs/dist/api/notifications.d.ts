import type { HttpClient } from '../http-client.js';
import type { Notification, NotificationFilters, CursorPaginationMeta, PagePaginationMeta } from '../models/index.js';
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
export declare class NotificationsApi {
    private readonly httpClient;
    constructor(httpClient: HttpClient);
    /** List notifications with optional filters and pagination. */
    list(filters?: NotificationFilters): Promise<NotificationListResponse>;
    /** Mark a notification as read. */
    markAsRead(id: string): Promise<MarkAsReadResponse>;
}
//# sourceMappingURL=notifications.d.ts.map