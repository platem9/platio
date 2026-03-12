/**
 * API methods for notifications.
 */
export class NotificationsApi {
    httpClient;
    constructor(httpClient) {
        this.httpClient = httpClient;
    }
    /** List notifications with optional filters and pagination. */
    async list(filters) {
        return this.httpClient.get('/notifications', filters);
    }
    /** Mark a notification as read. */
    async markAsRead(id) {
        return this.httpClient.put(`/notifications/${id}/read`);
    }
}
//# sourceMappingURL=notifications.js.map