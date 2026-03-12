"""API выплат."""

from __future__ import annotations

from typing import Any

from platio.http_client import HttpClient
from platio.models.payout import CreatePayoutRequest, PayoutDetail


class PayoutsApi:
    """Операции с выплатами."""

    def __init__(self, http_client: HttpClient) -> None:
        self._http = http_client

    def list(self, **filters: Any) -> dict[str, Any]:
        """Получить список выплат с фильтрами и пагинацией.

        Keyword Args:
            shop_id: Фильтр по ID магазина.
            status: Фильтр по статусу (0–3).
            date_from: Начало периода.
            date_to: Конец периода.
            search: Поиск по сумме, получателю, счёту.
            per_page: Количество записей на страницу (1–100, по умолчанию 20).
            pagination_type: Тип пагинации (``cursor`` / ``page``).
            page: Номер страницы.
            cursor: Курсор пагинации.

        Returns:
            Словарь с ключами ``data`` и ``meta``.
        """
        params = {k: v for k, v in filters.items() if v is not None}
        return self._http.get("/payouts", params=params)

    def create(self, data: CreatePayoutRequest | dict[str, Any]) -> dict[str, Any]:
        """Создать новую выплату.

        Args:
            data: Данные выплаты.

        Returns:
            Словарь с ``id``.
        """
        body = data.model_dump(exclude_none=True) if isinstance(data, CreatePayoutRequest) else data
        return self._http.post("/payouts", json=body)

    def get(self, payout_id: int) -> PayoutDetail:
        """Получить детальную информацию о выплате.

        Args:
            payout_id: ID выплаты.
        """
        response = self._http.get(f"/payouts/{payout_id}")
        return PayoutDetail.model_validate(response.get("data", {}))
