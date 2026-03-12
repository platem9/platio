"""HTTP-клиент для Platio API."""

from __future__ import annotations

from typing import Any

import requests

from platio.config import Config
from platio.exceptions import (
    ApiError,
    AuthenticationError,
    NotFoundError,
    ValidationError,
)


class HttpClient:
    """Обёртка над ``requests.Session`` для работы с Platio API."""

    def __init__(self, config: Config) -> None:
        self._config = config
        self._session = requests.Session()
        self._session.headers.update(
            {
                "Authorization": f"Bearer {config.token}",
                "Accept": "application/json",
                "Content-Type": "application/json",
            }
        )

    # ------------------------------------------------------------------
    # Public helpers
    # ------------------------------------------------------------------

    def get(self, path: str, params: dict[str, Any] | None = None) -> dict[str, Any]:
        """Выполняет GET-запрос к API.

        Args:
            path: Относительный путь (например ``/shops``).
            params: Query-параметры.

        Returns:
            Распарсенный JSON-ответ.
        """
        return self._request("GET", path, params=params)

    def post(self, path: str, json: dict[str, Any] | None = None) -> dict[str, Any]:
        """Выполняет POST-запрос к API.

        Args:
            path: Относительный путь.
            json: Тело запроса.

        Returns:
            Распарсенный JSON-ответ.
        """
        return self._request("POST", path, json=json)

    def put(self, path: str, json: dict[str, Any] | None = None) -> dict[str, Any]:
        """Выполняет PUT-запрос к API.

        Args:
            path: Относительный путь.
            json: Тело запроса.

        Returns:
            Распарсенный JSON-ответ.
        """
        return self._request("PUT", path, json=json)

    # ------------------------------------------------------------------
    # Internal
    # ------------------------------------------------------------------

    def _request(
        self,
        method: str,
        path: str,
        *,
        params: dict[str, Any] | None = None,
        json: dict[str, Any] | None = None,
    ) -> dict[str, Any]:
        url = f"{self._config.base_url.rstrip('/')}/{path.lstrip('/')}"

        response = self._session.request(
            method,
            url,
            params=params,
            json=json,
            timeout=self._config.timeout,
        )

        return self._handle_response(response)

    @staticmethod
    def _handle_response(response: requests.Response) -> dict[str, Any]:
        """Обрабатывает ответ API, при необходимости бросая исключение."""
        try:
            data: dict[str, Any] = response.json()
        except (ValueError, requests.exceptions.JSONDecodeError):
            data = {}

        if response.ok:
            return data

        message = data.get("message", response.reason or "Unknown error")
        status = response.status_code

        if status == 401:
            raise AuthenticationError(message, status, data)

        if status == 404:
            raise NotFoundError(message, status, data)

        if status == 422:
            errors = data.get("errors", {})
            raise ValidationError(message, status, data, errors=errors)

        raise ApiError(message, status, data)
