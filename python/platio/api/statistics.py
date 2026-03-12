"""API статистики."""

from __future__ import annotations

from typing import Any

from platio.http_client import HttpClient
from platio.models.statistics import Statistics, StatisticsBreakdown


class StatisticsApi:
    """Операции со статистикой."""

    def __init__(self, http_client: HttpClient) -> None:
        self._http = http_client

    def get(self, **params: Any) -> Statistics:
        """Получить общую статистику (KPI, график, выводы).

        Keyword Args:
            shop_id: ID магазина (обязательный).
            date_from: Начало периода (обязательный).
            date_to: Конец периода (обязательный).
            time_from: Время начала (``HH:MM``).
            time_to: Время конца (``HH:MM``).
            timezone: Таймзона (по умолчанию ``Europe/Moscow``).
            group_by: Группировка для графика (``day`` / ``week`` / ``month``).
            withdrawals_page: Страница истории выводов.
            withdrawals_per_page: Количество выводов на страницу.
        """
        query = {k: v for k, v in params.items() if v is not None}
        response = self._http.get("/statistics", params=query)
        return Statistics.model_validate(response.get("data", {}))

    def breakdown(self, **params: Any) -> StatisticsBreakdown:
        """Получить разбивку статистики (по статусам и методам).

        Keyword Args:
            shop_id: ID магазина (обязательный).
            date_from: Начало периода (обязательный).
            date_to: Конец периода (обязательный).
            timezone: Таймзона.
        """
        query = {k: v for k, v in params.items() if v is not None}
        response = self._http.get("/statistics/breakdown", params=query)
        return StatisticsBreakdown.model_validate(response.get("data", {}))
