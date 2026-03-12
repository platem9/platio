"""PlatioClient — главный фасад SDK."""

from __future__ import annotations

from typing import Any

from platio.api.balances import BalancesApi
from platio.api.notifications import NotificationsApi
from platio.api.payments import PaymentsApi
from platio.api.payouts import PayoutsApi
from platio.api.shops import ShopsApi
from platio.api.statistics import StatisticsApi
from platio.config import Config
from platio.http_client import HttpClient


class PlatioClient:
    """Фасад для работы с Platio API v3.

    Пример использования::

        client = PlatioClient(token="your-bearer-token")
        shops = client.shops.list()

    Args:
        token: Bearer-токен авторизации.
        **kwargs: Дополнительные параметры (``base_url``, ``timeout``).
    """

    def __init__(self, token: str, **kwargs: Any) -> None:
        self._config = Config(token=token, **kwargs)
        self._http = HttpClient(self._config)

        # Ленивые кеши
        self._shops: ShopsApi | None = None
        self._balances: BalancesApi | None = None
        self._payments: PaymentsApi | None = None
        self._payouts: PayoutsApi | None = None
        self._statistics: StatisticsApi | None = None
        self._notifications: NotificationsApi | None = None

    @property
    def shops(self) -> ShopsApi:
        """API магазинов."""
        if self._shops is None:
            self._shops = ShopsApi(self._http)
        return self._shops

    @property
    def balances(self) -> BalancesApi:
        """API балансов."""
        if self._balances is None:
            self._balances = BalancesApi(self._http)
        return self._balances

    @property
    def payments(self) -> PaymentsApi:
        """API платежей."""
        if self._payments is None:
            self._payments = PaymentsApi(self._http)
        return self._payments

    @property
    def payouts(self) -> PayoutsApi:
        """API выплат."""
        if self._payouts is None:
            self._payouts = PayoutsApi(self._http)
        return self._payouts

    @property
    def statistics(self) -> StatisticsApi:
        """API статистики."""
        if self._statistics is None:
            self._statistics = StatisticsApi(self._http)
        return self._statistics

    @property
    def notifications(self) -> NotificationsApi:
        """API уведомлений."""
        if self._notifications is None:
            self._notifications = NotificationsApi(self._http)
        return self._notifications
