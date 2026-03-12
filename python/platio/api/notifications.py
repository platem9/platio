"""API уведомлений."""

from __future__ import annotations

from typing import Any

from platio.http_client import HttpClient


class NotificationsApi:
    """Операции с уведомлениями."""

    def __init__(self, http_client: HttpClient) -> None:
        self._http = http_client

    def list(self, **filters: Any) -> dict[str, Any]:
        """Получить список уведомлений с пагинацией.

        Keyword Args:
            unread_only: Только непрочитанные.
            per_page: Количество записей на страницу (по умолчанию 20).
            pagination_type: Тип пагинации (``cursor`` / ``page``).
            cursor: Курсор пагинации.
            page: Номер страницы.

        Returns:
            Словарь с ключами ``data`` (содержит ``items`` и ``meta``).
        """
        params = {k: v for k, v in filters.items() if v is not None}
        return self._http.get("/notifications", params=params)

    def mark_as_read(self, notification_id: str) -> dict[str, Any]:
        """Пометить уведомление как прочитанное.

        Args:
            notification_id: ID уведомления (UUID).
        """
        return self._http.put(f"/notifications/{notification_id}/read")
