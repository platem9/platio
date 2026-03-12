"""API балансов."""

from __future__ import annotations

from platio.http_client import HttpClient
from platio.models.balance import Balance


class BalancesApi:
    """Операции с балансами магазинов."""

    def __init__(self, http_client: HttpClient) -> None:
        self._http = http_client

    def get_by_shop(self, shop_id: int) -> list[Balance]:
        """Получить балансы для указанного магазина.

        Args:
            shop_id: ID магазина.
        """
        response = self._http.get(f"/shops/{shop_id}/balances")
        return [Balance.model_validate(item) for item in response.get("data", [])]
