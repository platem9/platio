/** KPI metrics. */
export interface StatisticsKpi {
    turnover: number;
    income: number;
    average_check: number;
    payments_total: number;
    payments_created: number;
    refunds_total: number;
    refunds_count: number;
    refunds_rate: number;
    conversion_rate: number;
    balance: number;
    balance_available_simple: number;
    available_for_withdrawal: number;
    turnover_change: number;
    income_change: number;
    average_check_change: number;
    payments_total_change: number;
    refunds_total_change: number;
}
/** Daily statistics row. */
export interface DailyStat {
    date: string;
    created_count: number;
    processed_count: number;
    total_amount: number;
    commission_amount: number;
    net_amount: number;
    commission_rate: number;
    refunds_amount: number;
    error_amount: number;
}
/** Withdrawal history row. */
export interface Withdrawal {
    id: number;
    date: string;
    amount: number;
    currency: string;
    type: number;
    type_text: string;
    status: number;
    status_text: string;
    balance_type: number;
    balance_type_text: string;
    description: string | null;
}
/** Period information. */
export interface StatisticsPeriod {
    from: string;
    to: string;
    timezone: string;
}
/** Shop reference in statistics response. */
export interface StatisticsShop {
    id: number;
    name: string;
}
/** Full statistics response data. */
export interface Statistics {
    kpi: StatisticsKpi;
    daily_stats: DailyStat[];
    withdrawals: Withdrawal[];
    withdrawals_pagination: import('./pagination.js').PagePaginationMeta;
    period: StatisticsPeriod;
    shop: StatisticsShop;
}
/** Breakdown item (by status or by method). */
export interface BreakdownItem {
    label: string;
    count: number;
    amount: number;
}
/** Statistics breakdown response data. */
export interface StatisticsBreakdown {
    by_status: BreakdownItem[];
    by_method: BreakdownItem[];
    period: StatisticsPeriod;
    shop: StatisticsShop;
}
/** Parameters for fetching statistics. */
export interface StatisticsParams {
    shop_id: number;
    date_from: string;
    date_to: string;
    time_from?: string;
    time_to?: string;
    timezone?: string;
    group_by?: 'day' | 'week' | 'month';
    withdrawals_page?: number;
    withdrawals_per_page?: number;
}
/** Parameters for fetching statistics breakdown. */
export interface BreakdownParams {
    shop_id: number;
    date_from: string;
    date_to: string;
    timezone?: string;
}
//# sourceMappingURL=statistics.d.ts.map