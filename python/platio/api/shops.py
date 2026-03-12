"""API магазинов."""

from __future__ import annotations

from typing import Any

from platio.http_client import HttpClient
from platio.models.shop import (
    Shop,
    UpdatePaymentSettingsRequest,
    UpdatePayoutSettingsRequest,
)


class ShopsApi:
    """Операции с магазинами."""

    def __init__(self, http_client: HttpClient) -> None:
        self._http = http_client

    def list(self) -> list[Shop]:
        """Получить список магазинов текущего пользователя."""
        response = self._http.get("/shops")
        return [Shop.model_validate(item) for item in response.get("data", [])]

    def update_payment_settings(
        self,
        shop_id: int,
        data: UpdatePaymentSettingsRequest | dict[str, Any],
    ) -> dict[str, Any]:
        """Обновить настройки уведомлений о платежах.

        Args:
            shop_id: ID магазина.
            data: Настройки уведомлений.
        """
        body = data.model_dump(exclude_none=True) if isinstance(data, UpdatePaymentSettingsRequest) else data
        return self._http.put(f"/shops/{shop_id}/payment-settings", json=body)

    def update_payout_settings(
        self,
        shop_id: int,
        data: UpdatePayoutSettingsRequest | dict[str, Any],
    ) -> dict[str, Any]:
        """Обновить настройки уведомлений о выплатах.

        Args:
            shop_id: ID магазина.
            data: Настройки уведомлений.
        """
        body = data.model_dump(exclude_none=True) if isinstance(data, UpdatePayoutSettingsRequest) else data
        return self._http.put(f"/shops/{shop_id}/payout-settings", json=body)
