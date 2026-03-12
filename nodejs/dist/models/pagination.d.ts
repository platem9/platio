/** Cursor-based pagination metadata. */
export interface CursorPaginationMeta {
    per_page: number;
    next_cursor: string | null;
    prev_cursor: string | null;
    has_more: boolean;
}
/** Page-based pagination metadata. */
export interface PagePaginationMeta {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
}
/** Generic API response wrapper. */
export interface ApiResponse<T> {
    success: boolean;
    data: T;
    message?: string;
}
/** Paginated API response with meta information. */
export interface PaginatedResponse<T> {
    success: boolean;
    data: T[];
    meta?: CursorPaginationMeta | PagePaginationMeta;
}
//# sourceMappingURL=pagination.d.ts.map