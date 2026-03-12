"""API платежей."""

from __future__ import annotations

from typing import Any

from platio.http_client import HttpClient
from platio.models.payment import CreatePaymentRequest, PaymentDetail, Receipt


class PaymentsApi:
    """Операции с платежами."""

    def __init__(self, http_client: HttpClient) -> None:
        self._http = http_client

    def list(self, **filters: Any) -> dict[str, Any]:
        """Получить список платежей с фильтрами и пагинацией.

        Keyword Args:
            shop_id: Фильтр по ID магазина.
            status: Фильтр по статусу (0–6).
            date_from: Начало периода (Y-m-d).
            date_to: Конец периода (Y-m-d).
            search: Поиск по id, uuid, client, external_id.
            payment_method: Метод оплаты (``sbp`` / ``card``).
            amount_from: Сумма от.
            amount_to: Сумма до.
            per_page: Количество записей на страницу (1–100, по умолчанию 20).
            pagination_type: Тип пагинации (``cursor`` / ``page``).
            page: Номер страницы (для page-пагинации).
            cursor: Курсор (для cursor-пагинации).

        Returns:
            Словарь с ключами ``data`` и ``meta``.
        """
        params = {k: v for k, v in filters.items() if v is not None}
        return self._http.get("/payments", params=params)

    def create(self, data: CreatePaymentRequest | dict[str, Any]) -> dict[str, Any]:
        """Создать новый платёж.

        Args:
            data: Данные платежа.

        Returns:
            Словарь с ``id`` и ``payment_url``.
        """
        body = data.model_dump(exclude_none=True) if isinstance(data, CreatePaymentRequest) else data
        return self._http.post("/payments", json=body)

    def get(self, payment_id: int) -> PaymentDetail:
        """Получить детальную информацию о платеже.

        Args:
            payment_id: ID платежа.
        """
        response = self._http.get(f"/payments/{payment_id}")
        return PaymentDetail.model_validate(response.get("data", {}))

    def refund(self, payment_id: int) -> dict[str, Any]:
        """Оформить возврат по платежу.

        Args:
            payment_id: ID платежа.
        """
        return self._http.put(f"/payments/{payment_id}")

    def get_receipts(self, payment_id: int) -> list[Receipt]:
        """Получить список чеков по платежу.

        Args:
            payment_id: ID платежа.
        """
        response = self._http.get(f"/payments/{payment_id}/receipt")
        items = response.get("data", {}).get("items", [])
        return [Receipt.model_validate(item) for item in items]
