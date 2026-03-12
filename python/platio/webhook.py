"""WebhookHandler — обработка вебхуков от Platio."""

from __future__ import annotations

import json
from typing import Any

from platio.models.webhook import WebhookPayload


class WebhookHandler:
    """Обработчик вебхуков Platio.

    Пример использования с Flask::

        handler = WebhookHandler()

        @app.post("/webhook")
        def webhook():
            payload = handler.parse_from_request(request)
            if payload.is_success:
                ...
    """

    @staticmethod
    def parse(body: str | bytes) -> WebhookPayload:
        """Разобрать тело вебхука.

        Args:
            body: JSON-строка или байты.

        Returns:
            Распарсенный :class:`WebhookPayload`.

        Raises:
            ValueError: Если ``body`` не является валидным JSON.
        """
        if isinstance(body, bytes):
            body = body.decode("utf-8")
        data: dict[str, Any] = json.loads(body)
        return WebhookPayload.model_validate(data)

    @staticmethod
    def parse_from_request(request: Any) -> WebhookPayload:
        """Разобрать вебхук из HTTP-запроса (Flask / Django).

        Для Flask используется ``request.data``, для Django — ``request.body``.

        Args:
            request: Объект HTTP-запроса (Flask или Django).

        Returns:
            Распарсенный :class:`WebhookPayload`.
        """
        # Flask: request.data (bytes), Django: request.body (bytes)
        body: bytes = getattr(request, "data", None) or getattr(request, "body", b"")
        return WebhookHandler.parse(body)
