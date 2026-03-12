"""Модели статистики."""

from __future__ import annotations

from typing import Any

from pydantic import BaseModel

from platio.models.pagination import PagePaginationMeta


class StatisticsKpi(BaseModel):
    """KPI-показатели за период."""

    turnover: float | None = None
    income: float | None = None
    average_check: float | None = None
    payments_total: int | None = None
    payments_created: int | None = None
    refunds_total: float | None = None
    refunds_count: int | None = None
    refunds_rate: float | None = None
    conversion_rate: float | None = None
    balance: float | None = None
    balance_available_simple: float | None = None
    available_for_withdrawal: float | None = None
    turnover_change: float | None = None
    income_change: float | None = None
    average_check_change: float | None = None
    payments_total_change: float | None = None
    refunds_total_change: float | None = None


class DailyStat(BaseModel):
    """Запись дневной статистики."""

    date: str
    created_count: int | None = None
    processed_count: int | None = None
    total_amount: float | None = None
    commission_amount: float | None = None
    net_amount: float | None = None
    commission_rate: float | None = None
    refunds_amount: float | None = None
    error_amount: float | None = None


class Withdrawal(BaseModel):
    """Запись вывода средств."""

    id: int
    date: str | None = None
    amount: float | None = None
    currency: str | None = None
    type: int | None = None
    type_text: str | None = None
    status: int | None = None
    status_text: str | None = None
    balance_type: int | None = None
    balance_type_text: str | None = None
    description: str | None = None


class PeriodInfo(BaseModel):
    """Информация о периоде."""

    from_: str | None = None
    to: str | None = None
    timezone: str | None = None

    model_config = {"populate_by_name": True}

    def __init__(self, **data: Any) -> None:
        # Перекладываем 'from' → 'from_', т.к. from — зарезервированное слово
        if "from" in data:
            data["from_"] = data.pop("from")
        super().__init__(**data)


class ShopInfo(BaseModel):
    """Краткая информация о магазине в контексте статистики."""

    id: int
    name: str | None = None


class Statistics(BaseModel):
    """Полная статистика (KPI, график, выводы)."""

    kpi: StatisticsKpi | None = None
    daily_stats: list[DailyStat] = []
    withdrawals: list[Withdrawal] = []
    withdrawals_pagination: PagePaginationMeta | None = None
    period: PeriodInfo | None = None
    shop: ShopInfo | None = None


class BreakdownItem(BaseModel):
    """Элемент разбивки (по статусу или методу)."""

    label: str
    count: int
    amount: float


class StatisticsBreakdown(BaseModel):
    """Разбивка статистики (по статусам и методам)."""

    by_status: list[BreakdownItem] = []
    by_method: list[BreakdownItem] = []
    period: PeriodInfo | None = None
    shop: ShopInfo | None = None
