"""Исключения Platio SDK."""

from __future__ import annotations

from typing import Any


class PlatioError(Exception):
    """Базовое исключение Platio SDK."""


class ApiError(PlatioError):
    """Ошибка API-запроса."""

    def __init__(
        self,
        message: str,
        status_code: int,
        response: dict[str, Any] | None = None,
    ) -> None:
        self.message = message
        self.status_code = status_code
        self.response = response or {}
        super().__init__(f"[{status_code}] {message}")


class AuthenticationError(ApiError):
    """Ошибка аутентификации (HTTP 401)."""


class NotFoundError(ApiError):
    """Ресурс не найден (HTTP 404)."""


class ValidationError(ApiError):
    """Ошибка валидации (HTTP 422)."""

    def __init__(
        self,
        message: str,
        status_code: int = 422,
        response: dict[str, Any] | None = None,
        errors: dict[str, list[str]] | None = None,
    ) -> None:
        super().__init__(message, status_code, response)
        self.errors = errors or {}
