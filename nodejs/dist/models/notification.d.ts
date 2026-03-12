/** Notification entity. */
export interface Notification {
    id: string;
    user_text: string;
    read_at: string | null;
    created_at: string;
}
/** Filters for listing notifications. */
export interface NotificationFilters {
    unread_only?: boolean;
    per_page?: number;
    pagination_type?: 'cursor' | 'page';
    cursor?: string;
    page?: number;
}
//# sourceMappingURL=notification.d.ts.map